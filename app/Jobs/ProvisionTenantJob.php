<?php

namespace App\Jobs;

use App\Models\Addon;
use App\Models\Invoice;
use App\Models\Plan;
use App\Models\Tenant;
use App\Models\TenantAddon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProvisionTenantJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(public Invoice $invoice)
    {
    }

    public function handle(): void
    {
        $payload = $this->invoice->payload_items ?? [];
        $plan = Plan::findOrFail($this->invoice->plan_id);
        $tenantId = $this->invoice->tenant_id;

        $cycleMonths = $plan->billing_cycle === 'yearly' ? 12 : 1;
        $endsAt = now()->addMonths($cycleMonths);

        $includeAddons = (bool) $plan->include_addons;
        $hasCms = $includeAddons || in_array('cms_frontpage', $payload['addons'] ?? [], true);
        $hasPlaybox = $includeAddons || in_array('playbox', $payload['addons'] ?? [], true);

        $tenant = Tenant::find($tenantId);

        if (!$tenant) {
            $tenant = Tenant::create([
                'id' => $tenantId,
                'business_name' => $payload['business_name'] ?? 'PlayRent Studio',
                'owner_name' => $payload['owner_name'] ?? 'Owner',
                'email' => $payload['email'] ?? 'owner@playrent.local',
                'phone' => $payload['phone'] ?? null,
                'plan_id' => $plan->id,
                'status' => 'active',
                'has_cms' => $hasCms,
                'has_playbox' => $hasPlaybox,
                'subscription_ends_at' => $endsAt,
                'initial_password' => $payload['password'] ?? 'password123',
            ]);

            $subdomain = $payload['domain'] ?? ($tenantId . '.' . parse_url(config('app.url'), PHP_URL_HOST));
            $tenant->domains()->create([
                'domain' => $subdomain,
                'is_primary' => true,
                'is_custom' => false,
                'ssl_status' => 'active',
            ]);
        } else {
            $tenant->update([
                'status' => 'active',
                'has_cms' => $hasCms,
                'has_playbox' => $hasPlaybox,
                'subscription_ends_at' => $endsAt,
            ]);
        }

        // Sync tenant_addons table
        $addonCodes = [];
        if ($hasCms) {
            $addonCodes[] = 'cms_frontpage';
        }
        if ($hasPlaybox) {
            $addonCodes[] = 'playbox';
        }

        foreach ($addonCodes as $code) {
            $addon = Addon::where('code', $code)->first();
            if ($addon) {
                TenantAddon::updateOrCreate(
                    ['tenant_id' => $tenant->id, 'addon_id' => $addon->id],
                    [
                        'is_included_in_plan' => $includeAddons,
                        'status' => 'active',
                        'auto_renew' => true,
                        'starts_at' => now(),
                        'expires_at' => $endsAt,
                    ]
                );
            }
        }

        Log::info("Tenant [{$tenant->id}] provisioned successfully.");
    }
}
