<?php

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TenantDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = tenant();
        $now = now();

        // 1. Default Main Branch
        $branchId = DB::table('branches')->insertGetId([
            'branch_code' => 'PUSAT-01',
            'name' => 'Cabang Pusat',
            'address' => 'Alamat belum diatur',
            'phone' => $tenant->phone ?? null,
            'operating_hours' => json_encode(['open' => '09:00', 'close' => '02:00']),
            'is_main' => true,
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2. Owner Account
        $ownerEmail = $tenant->email ?? 'owner@playrent.local';
        $initialPassword = $tenant->getInternal('initial_password') ?? 'password123';

        if (!DB::table('users')->where('email', $ownerEmail)->exists()) {
            DB::table('users')->insert([
                'branch_id' => null, // Owner has access to all branches
                'name' => $tenant->owner_name ?? 'Owner',
                'email' => $ownerEmail,
                'phone' => $tenant->phone ?? null,
                'password' => Hash::make($initialPassword),
                'role' => 'owner',
                'menu_permissions' => null, // Owner bypasses menu_permissions
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 3. Default Console Categories & Packages
        $ps4Id = DB::table('console_categories')->insertGetId([
            'name' => 'PS4 Pro',
            'hourly_rate' => 10000,
            'description' => 'TV 43" 4K + 2 Stik Ori',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $ps5Id = DB::table('console_categories')->insertGetId([
            'name' => 'PS5 Digital',
            'hourly_rate' => 15000,
            'description' => 'TV 50" 4K 120Hz + DualSense',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('rental_packages')->insert([
            [
                'category_id' => $ps4Id,
                'name' => 'Paket 2 Jam PS4',
                'package_type' => 'regular',
                'duration_minutes' => 120,
                'price' => 18000,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category_id' => $ps5Id,
                'name' => 'Paket 2 Jam PS5',
                'package_type' => 'regular',
                'duration_minutes' => 120,
                'price' => 28000,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'category_id' => $ps4Id,
                'name' => 'Paket Malam PS4 (22:00 - 06:00)',
                'package_type' => 'night',
                'duration_minutes' => 480,
                'price' => 45000,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 4. Default Rental Units
        DB::table('rental_units')->insert([
            [
                'branch_id' => $branchId,
                'category_id' => $ps5Id,
                'unit_code' => 'TV-01',
                'name' => 'PS5 Arena 01',
                'status' => 'available',
                'control_type' => 'none',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'branch_id' => $branchId,
                'category_id' => $ps4Id,
                'unit_code' => 'TV-02',
                'name' => 'PS4 Pro 02',
                'status' => 'available',
                'control_type' => 'none',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 5. Default F&B Products & Branch Stock
        $indomieId = DB::table('products')->insertGetId([
            'name' => 'Indomie Goreng Telur',
            'category' => 'food',
            'price' => 10000,
            'stock' => 20,
            'track_stock' => true,
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $esTehId = DB::table('products')->insertGetId([
            'name' => 'Es Teh Manis',
            'category' => 'beverage',
            'price' => 4000,
            'stock' => 40,
            'track_stock' => true,
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('branch_product_stocks')->insert([
            ['branch_id' => $branchId, 'product_id' => $indomieId, 'stock' => 20, 'created_at' => $now, 'updated_at' => $now],
            ['branch_id' => $branchId, 'product_id' => $esTehId, 'stock' => 40, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 6. Default CMS Settings
        DB::table('cms_settings')->insert([
            'site_title' => $tenant->business_name ?? 'PlayRent Lounge',
            'hero_title' => 'Main PS5 4K 120Hz & VIP Room Ternyaman di Kotamu',
            'hero_subtitle' => 'Nikmati pengalaman gaming bebas lag, stik original terawat, dan layanan lengkap.',
            'whatsapp_number' => $tenant->phone ?? '6281234567890',
            'operating_hours' => json_encode(['Senin - Minggu' => '09:00 - 02:00 WIB']),
            'theme_color' => '#2563EB',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
