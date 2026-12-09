<?php

namespace Database\Seeders;

use App\Models\Addon;
use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanAndAddonSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            // Starter
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'billing_cycle' => 'monthly',
                'price' => 99000,
                'max_branches' => 1,
                'max_units' => 10,
                'max_operators' => 2,
                'allow_custom_domain' => true,
                'allow_tv_control' => false,
                'include_addons' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'billing_cycle' => 'yearly',
                'price' => 990000,
                'max_branches' => 1,
                'max_units' => 10,
                'max_operators' => 2,
                'allow_custom_domain' => true,
                'allow_tv_control' => false,
                'include_addons' => false,
                'is_active' => true,
            ],
            // Pro
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'billing_cycle' => 'monthly',
                'price' => 199000,
                'max_branches' => 3,
                'max_units' => null,
                'max_operators' => null,
                'allow_custom_domain' => true,
                'allow_tv_control' => true,
                'include_addons' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'billing_cycle' => 'yearly',
                'price' => 1990000,
                'max_branches' => 3,
                'max_units' => null,
                'max_operators' => null,
                'allow_custom_domain' => true,
                'allow_tv_control' => true,
                'include_addons' => false,
                'is_active' => true,
            ],
            // Business
            [
                'name' => 'Business',
                'slug' => 'business',
                'billing_cycle' => 'monthly',
                'price' => 349000,
                'max_branches' => null,
                'max_units' => null,
                'max_operators' => null,
                'allow_custom_domain' => true,
                'allow_tv_control' => true,
                'include_addons' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Business',
                'slug' => 'business',
                'billing_cycle' => 'yearly',
                'price' => 3490000,
                'max_branches' => null,
                'max_units' => null,
                'max_operators' => null,
                'allow_custom_domain' => true,
                'allow_tv_control' => true,
                'include_addons' => true,
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(
                ['slug' => $plan['slug'], 'billing_cycle' => $plan['billing_cycle']],
                $plan
            );
        }

        $addons = [
            [
                'code' => 'cms_frontpage',
                'name' => 'CMS & Website Frontpage',
                'price_monthly' => 49000,
                'price_yearly' => 490000,
                'is_active' => true,
            ],
            [
                'code' => 'playbox',
                'name' => 'Manajemen Sewa Keluar (Playbox)',
                'price_monthly' => 59000,
                'price_yearly' => 590000,
                'is_active' => true,
            ],
        ];

        foreach ($addons as $addon) {
            Addon::updateOrCreate(['code' => $addon['code']], $addon);
        }
    }
}
