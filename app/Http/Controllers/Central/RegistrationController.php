<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use App\Jobs\ProvisionTenantJob;
use App\Models\Addon;
use App\Models\Invoice;
use App\Models\Plan;
use App\Services\Payment\SumopodPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    public function index()
    {
        $plans = Plan::where('is_active', true)->orderBy('price')->get();
        $addons = Addon::where('is_active', true)->get();

        return view('central.register', compact('plans', 'addons'));
    }

    public function store(Request $request, SumopodPaymentService $paymentService)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:120',
            'subdomain' => 'required|alpha_dash|min:3|max:40|unique:tenants,id',
            'owner_name' => 'required|string|max:100',
            'email' => 'required|email|max:120',
            'phone' => 'required|string|max:30',
            'password' => 'required|string|min:6',
            'plan_id' => 'required|exists:plans,id',
            'addons' => 'nullable|array',
            'addons.*' => 'in:cms_frontpage,playbox',
        ]);

        $plan = Plan::findOrFail($validated['plan_id']);
        $selectedAddons = $validated['addons'] ?? [];
        $amount = (float) $plan->price;

        if (!$plan->include_addons && !empty($selectedAddons)) {
            $addonModels = Addon::whereIn('code', $selectedAddons)->get();
            foreach ($addonModels as $addon) {
                $amount += $plan->billing_cycle === 'yearly'
                    ? (float) $addon->price_yearly
                    : (float) $addon->price_monthly;
            }
        }

        $tenantSlug = Str::lower($validated['subdomain']);
        $centralHost = parse_url(config('app.url'), PHP_URL_HOST) ?: 'localhost';
        $domain = "{$tenantSlug}.{$centralHost}";
        $invoiceNumber = 'INV-REG-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

        $invoice = Invoice::create([
            'invoice_number' => $invoiceNumber,
            'tenant_id' => $tenantSlug,
            'plan_id' => $plan->id,
            'invoice_type' => 'initial_registration',
            'amount' => $amount,
            'status' => 'pending',
            'payment_gateway' => 'sumopod',
            'payload_items' => [
                'business_name' => $validated['business_name'],
                'owner_name' => $validated['owner_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => $validated['password'],
                'domain' => $domain,
                'addons' => $selectedAddons,
            ],
        ]);

        $checkout = $paymentService->createCheckout($invoice, [
            'name' => $validated['owner_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
        ]);

        return redirect()->away($checkout['checkout_url']);
    }

    public function simulateCheckout(string $invoiceNumber)
    {
        $invoice = Invoice::where('invoice_number', $invoiceNumber)->firstOrFail();

        return view('central.simulate-checkout', compact('invoice'));
    }

    public function confirmSimulatedPayment(string $invoiceNumber)
    {
        $invoice = Invoice::where('invoice_number', $invoiceNumber)->firstOrFail();

        if ($invoice->status !== 'paid') {
            $invoice->update([
                'status' => 'paid',
                'payment_method' => 'sumopod_qris',
                'paid_at' => now(),
            ]);

            if ($invoice->invoice_type === 'initial_registration') {
                ProvisionTenantJob::dispatchSync($invoice);
            }
        }

        return redirect()->route('central.registration.success', ['invoice' => $invoice->invoice_number]);
    }

    public function success(Request $request)
    {
        $invoice = Invoice::where('invoice_number', $request->query('invoice'))->firstOrFail();
        $domain = $invoice->payload_items['domain'] ?? '';

        return view('central.success', compact('invoice', 'domain'));
    }
}
