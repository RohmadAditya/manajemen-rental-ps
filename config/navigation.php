<?php

return [
    'groups' => [
        [
            'id' => 'grp_ops',
            'title' => '1. Operasional Harian',
            'default_open' => true,
            'items' => [
                ['id' => 'dashboard', 'label' => 'Dashboard & Billing PS', 'icon' => 'monitor-play', 'route' => 'tenant.dashboard'],
                ['id' => 'pos_fnb', 'label' => 'Kasir F&B (POS Cepat)', 'icon' => 'coffee', 'route' => 'tenant.pos.index'],
                ['id' => 'history', 'label' => 'History Transaksi Billing', 'icon' => 'receipt', 'route' => 'tenant.history.index'],
                ['id' => 'shift', 'label' => 'Kontrol Shift', 'icon' => 'clock', 'route' => 'tenant.shifts.index'],
                ['id' => 'expenses', 'label' => 'Kas Keluar', 'icon' => 'arrow-up-right', 'route' => 'tenant.expenses.index'],
            ],
        ],
        [
            'id' => 'grp_addon',
            'title' => '2. Modul Add-On',
            'default_open' => true,
            'items' => [
                ['id' => 'playbox', 'label' => 'Transaksi Sewa Playbox', 'icon' => 'package', 'route' => 'tenant.playbox.index', 'badge' => 'ADD-ON', 'addon' => 'has_playbox'],
                ['id' => 'playbox_history', 'label' => 'History Sewa Playbox', 'icon' => 'history', 'route' => 'tenant.playbox.history', 'badge' => 'ADD-ON', 'addon' => 'has_playbox'],
                ['id' => 'cms', 'label' => 'CMS Website Frontpage', 'icon' => 'layout-template', 'route' => 'tenant.cms.index', 'badge' => 'ADD-ON', 'addon' => 'has_cms'],
            ],
        ],
        [
            'id' => 'grp_master',
            'title' => '3. Master Data',
            'default_open' => false,
            'items' => [
                ['id' => 'master_branches', 'label' => 'Master Cabang & Lokasi', 'icon' => 'map-pin', 'route' => 'tenant.master.branches.index'],
                ['id' => 'master_packages', 'label' => 'Master Kategori & Paket', 'icon' => 'tags', 'route' => 'tenant.master.packages.index'],
                ['id' => 'master_units', 'label' => 'Master Unit PS & Perangkat', 'icon' => 'tv', 'route' => 'tenant.master.units.index'],
                ['id' => 'master_products', 'label' => 'Master Produk & Stok F&B', 'icon' => 'box', 'route' => 'tenant.master.products.index'],
                ['id' => 'master_playbox', 'label' => 'Master Unit Playbox', 'icon' => 'briefcase', 'route' => 'tenant.master.playbox.index', 'badge' => 'ADD-ON', 'addon' => 'has_playbox'],
                ['id' => 'branch_transfers', 'label' => 'Transfer Antar-Cabang', 'icon' => 'arrow-left-right', 'route' => 'tenant.transfers.index', 'badge' => 'BUSINESS', 'business_only' => true],
                ['id' => 'master_employees', 'label' => 'Master Karyawan & Akses', 'icon' => 'users', 'route' => 'tenant.master.employees.index'],
            ],
        ],
        [
            'id' => 'grp_report',
            'title' => '4. Laporan & Analitik',
            'default_open' => true,
            'items' => [
                ['id' => 'reports', 'label' => 'Laporan Keuangan & Analitik', 'icon' => 'bar-chart-3', 'route' => 'tenant.reports.index'],
            ],
        ],
        [
            'id' => 'grp_saas',
            'title' => '5. Pengaturan SaaS',
            'default_open' => true,
            'items' => [
                ['id' => 'saas_billing', 'label' => 'Profil & Langganan SaaS', 'icon' => 'crown', 'route' => 'tenant.saas.billing'],
            ],
        ],
    ],
];
