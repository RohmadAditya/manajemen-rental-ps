# **DOKUMEN RENCANA PENGEMBANGAN SISTEM (SOFTWARE DEVELOPMENT PLAN)**

# **Proyek: Platform SaaS Manajemen Rental PlayStation**

## **Informasi Dokumen & Log Revisi**

| Parameter | Keterangan Dokumen |
| :---- | :---- |
| **Nama Proyek** | SaaS Manajemen Rental PlayStation |
| **Status Dokumen** | Living Document (Dapat disesuaikan mengikuti hasil diskusi lanjutan) |
| **Arsitektur Utama** | Multi-Tenancy (*Database-per-Tenant*) |
| **Stack Utama** | Laravel, Laravel Reverb (WebSocket), MySQL/MariaDB, Tailwind CSS, PWA & IndexedDB (Offline-First), Nginx, Cloudflare, Payment Gateway (Midtrans/Xendit/Tripay), Client Agent (Android TV, Windows PC, ESP8266), DataTables (DataTables.js v2 & Yajra Laravel DataTables) |

| Versi | Tanggal | Deskripsi Perubahan |
| :---- | :---- | :---- |
| **1.0** | 6 Desember 2026 | Inisiasi dokumen rencana pengembangan standar, penetapan ruang lingkup fitur (Core, Add-On CMS Frontpage, Add-On Playbox), arsitektur Multi-Tenancy Database-per-Tenant, dan alur otomatisasi provisioning database pasca-pembayaran. |
| **1.1** | 6 Desember 2026 | Penetapan package stancl/tenancy sebagai arsitektur multi-tenancy Laravel untuk dukungan custom domain, serta perancangan lengkap skema tabel database Central (saas\_central) dan database Tenant. |
| **1.2** | 6 Desember 2026 | Perumusan spesifikasi detail alur bisnis billing unit PS (paket reguler, paket malam, open billing, pindah unit, dan tutup shift) serta alur operasional sewa keluar Playbox, beserta penyesuaian kolom pendukung pada skema tabel tenant. |
| **1.3** | 6 Desember 2026 | Perancangan struktur paket harga langganan SaaS (Starter, Pro, Business), penetapan harga modul add-on (CMS Frontpage & Playbox), serta spesifikasi teknis alur upgrade, downgrade, kalkulasi prorata, masa tenggang (grace period), dan mekanisme suspend beserta penyesuaian kolom pada saas\_central. |
| **1.4** | 7 Desember 2026 | Penetapan standar desain UI/UX (DESIGN.md) dengan sistem Dual-Theme Switching (Console Lounge Dark & Clean Modern POS Light), standar tipografi tabular, tata letak sidebar operasional tenant, dan struktur halaman publik Frontpage CMS. |
| **1.5** | 7 Desember 2026 | Penambahan spesifikasi arsitektur Kontrol TV & PC Otomatis berbasis WebSocket mandiri (Laravel Reverb), dukungan klien multi-perangkat (Android TV Agent, Windows PC Agent, STB Android Unlocked, dan modul ESP8266 IR/Relay), mekanisme fail-safe anti-putus internet, serta penyesuaian skema tabel tenant. |
| **1.6** | 7 Desember 2026 | Penambahan spesifikasi Arsitektur Offline-First 3 Lapis (PWA/IndexedDB, Offline Time-Token PIN, Fallback LAN, dan Monotonic Clock) untuk skenario putus jaringan total (0% internet) serta fitur Jeda Massal saat mati listrik; penyesuaian skema tabel tenant (offline\_secret\_key, client\_uuid, is\_offline\_synced); serta restrukturisasi navigasi dashboard menjadi 5 kelompok modul (Modul Master Data terpisah, menu History Transaksi, pola CRUD Modal Dialog, default tema Clean Modern POS, dan toggle ikon Matahari/Bulan). |
| **1.7** | 8 Desember 2026 | Revisi struktur paket langganan SaaS berbasis Multi-Cabang (Starter 1 cabang maks. 10 unit & 2 operator \+ Custom Domain, Pro 1–3 cabang unlimited unit/operator, Business unlimited cabang \+ fitur konsolidasi lintas cabang, role Manajer Cabang, transfer stok antar-cabang, & gratis bundling add-on), penambahan opsi add-on ekstra cabang, serta penyesuaian skema database pusat (max\_branches, include\_addons) dan skema database tenant (tabel branches, branch\_product\_stocks, branch\_transfers, serta kolom branch\_id). |
| **1.8** | 9 Desember 2026 | Penyesuaian hak akses fitur Otomatisasi Kontrol TV & PC (WebSocket) agar hanya tersedia pada Paket Pro ke atas (Pro & Business), penghapusan opsi add-on ekstra cabang (extra\_branch) pada Paket Pro sehingga ekspansi di atas 3 cabang langsung diarahkan upgrade ke Paket Business, serta penambahan atribut allow\_tv\_control pada tabel plans. |

| 1.9 | 9 Desember 2026 | Pembaruan operasional dan UI/UX meliputi: sidebar navigasi expand/collapse (5 kelompok, 17 menu); opsi pembayaran Prepaid & Postpaid pada Billing PS beserta pemesanan F\&B sekalian bayar; penambahan fase persiapan unit (preparing) sebelum timer billing dimulai (checklist TV, PS, stik); penyeragaman tampilan Transaksi Sewa Playbox bergaya Live Card Grid seperti Billing PS serta penambahan menu History Sewa Playbox; penambahan metode bayar (Tunai \+ kembalian, QRIS, Transfer) pada Kasir F\&B (POS Cepat); pemisahan menu Kontrol Shift dan Kas Keluar; tampilan Laporan Keuangan & Analitik berbasis Card KPI (Omzet, Cashflow, Shift, Billing, F\&B/Playbox, Kas Keluar, Utilisasi); manajemen hak akses menu granular per karyawan oleh Owner (menu\_permissions); serta penerapan DataTables (DataTables.js v2 \+ Yajra Laravel DataTables server-side processing & fallback IndexedDB offline) di seluruh tabel sistem beserta penyesuaian skema database tenant. |
| :---- | :---- | :---- |

# **1\. Pendahuluan & Tujuan Proyek**

## **1.1. Latar Belakang**

Platform SaaS (*Software as a Service*) Rental PlayStation dirancang untuk membantu pemilik usaha rental PlayStation mengelola operasional harian secara terstruktur, akurat, dan terpusat. Untuk menjamin keamanan, privasi, dan kejelasan pemisahan data antar-pelanggan (*tenant*), sistem menerapkan isolasi database terpisah untuk setiap pelanggan yang berlangganan.

## **1.2. Tujuan Pengembangan**

* Menyediakan sistem manajemen operasional rental PlayStation (billing waktu bermain, manajemen unit konsol, dan laporan keuangan akhir) berbasis *cloud*.  
* Menyediakan fitur tambahan (*add-on*) modular berupa Website Frontpage dengan CMS serta Manajemen Sewa Keluar (Playbox).  
* Mengotomatiskan proses pendaftaran pelanggan, pembayaran langganan melalui *payment gateway*, hingga pembuatan database dan aktivasi subdomain secara instan tanpa intervensi manual.

# **2\. Ruang Lingkup Fitur Sistem**

## **2.1. Modul Utama (Core System)**

* **Manajemen Operasional Rental:** Pencatatan sesi bermain unit konsol (PS3, PS4, PS5), pengaturan paket durasi (per jam, paket hemat, *open billing*), perpindahan unit, serta pencatatan transaksi tambahan (makanan/minuman).  
* **Laporan Akhir & Keuangan:** Rekapitulasi pendapatan per *shift*, laporan transaksi harian dan bulanan, ringkasan tingkat utilisasi tiap unit konsol, serta laporan arus kas operasional.  
* **Manajemen Pengguna Internal Tenant:** Pengaturan hak akses peran (*role-based access*) untuk Owner (pemilik rental) dan Operator/Kasir.

## **2.2. Modul Add-On: CMS & Website Frontpage**

* Website profil publik khusus untuk masing-masing *tenant* yang dapat diakses melalui subdomain (contoh: `namarental.domainkamu.com`) maupun *custom domain*.  
* Sistem manajemen konten (CMS) bagi pemilik rental untuk mengatur informasi profil usaha, daftar harga paket sewa, katalog konsol dan *game* tersedia, galeri fasilitas, jam operasional, serta tautan kontak/lokasi.

## **2.3. Modul Add-On: Manajemen Sewa Keluar (Playbox)**

* Pengelolaan unit Playbox portabel yang disewakan untuk dibawa pulang oleh pelanggan.  
* Pencatatan data penyewa dan jaminan identitas (seperti KTP/SIM), durasi sewa harian atau mingguan, status ketersediaan unit Playbox, jadwal pengantaran dan penjemputan, serta kalkulasi denda keterlambatan pengembalian.

## **2.4. Modul Platform Pusat (Central SaaS & Billing)**

* Portal pendaftaran *tenant* baru, pemilihan paket langganan inti, serta pemilihan modul *add-on* (CMS Frontpage dan/atau Playbox).  
* Integrasi *Payment Gateway* untuk pembayaran langganan awal maupun perpanjangan masa aktif.  
* Otomatisasi aktivasi akun, penambahan *add-on* berjalan, dan pembatasan akses (*suspend*) apabila masa langganan berakhir.

# **3\. Arsitektur Sistem & Multi-Tenancy (Hasil Pembahasan Teknis)**

## **3.1. Strategi Isolasi Data: Database-per-Tenant**

Untuk mencegah data antar-*customer* tercampur dalam satu database, sistem dibagi menjadi dua lapisan penyimpanan:

1. **Database Pusat (`saas_central`):**  
   * Menyimpan data master seluruh *tenant* (pemilik rental PS).  
   * Menyimpan pemetaan (*mapping*) subdomain dan *custom domain* ke database masing-masing *tenant*.  
   * Menyimpan nama database unik milik setiap *tenant* (contoh: `tenant_namarental`).  
   * Menyimpan status langganan dan *flag* aktivasi *add-on* (`has_cms`, `has_playbox`).  
   * Menyimpan riwayat faktur (*invoice*) dan status pembayaran ke platform SaaS.  
2. **Database Per Customer (`tenant_<namarental>`):**  
   * Setiap *customer* mendapatkan satu database terpisah secara penuh.  
   * Seluruh data operasional harian, laporan keuangan akhir, data sewa Playbox, dan konten CMS *frontpage* tersimpan eksklusif di dalam database milik *tenant* tersebut.

## **3.2. Pengelolaan Skema Add-On Menggunakan Feature Flag**

* Seluruh struktur tabel—baik tabel operasional inti maupun tabel *add-on* (`cms_*` dan `playbox_*`)—tetap dibuat secara seragam di dalam setiap database *tenant* sejak proses inisialisasi awal.  
* Akses terhadap fitur dan menu *add-on* dikendalikan melalui *feature flag* yang tersimpan di `saas_central`. Pendekatan ini memastikan struktur skema database seluruh *tenant* tetap konsisten sehingga memudahkan pembaruan struktur tabel (migrasi massal) di masa mendatang.

## **3.3. Alur Otomatisasi Pembuatan Database Pasca-Pembayaran**

Proses pembuatan database otomatis berjalan secara asinkron menggunakan mekanisme Webhook Payment Gateway dan Background Queue Worker dengan tahapan sebagai berikut:

1. **Penerimaan & Validasi Webhook Payment Gateway:**  
   * Saat pelanggan menyelesaikan pembayaran di Midtrans, Xendit, atau Tripay, *payment gateway* mengirimkan HTTP POST ke *endpoint* *webhook* aplikasi pusat (`/api/webhook/payment`).  
   * Sistem memvalidasi keaslian permintaan menggunakan *signature key* dan memeriksa idempotenitas (*idempotency*—memastikan status *invoice* di `saas_central` belum berstatus *paid*) agar tidak terjadi pembuatan database ganda.  
2. **Pengiriman Tugas ke Background Queue Worker:**  
   * Karena pembuatan database dan migrasi tabel memerlukan waktu sekitar 2 hingga 5 detik, proses tidak dijalankan secara sinkron di dalam *controller webhook*.  
   * Sistem mengubah status transaksi menjadi *paid*, mendorong *job* ke antrean latar belakang (`ProvisionTenantJob`), dan langsung mengembalikan respons HTTP 200 OK ke *payment gateway* guna menghindari *timeout*.  
3. **Eksekusi Pembuatan Database Dinamis (CREATE DATABASE):**  
   * Di dalam `ProvisionTenantJob`, sistem membentuk nama database unik berdasarkan subdomain *tenant* (misalnya `tenant_arena_ps_01`).  
   * Menggunakan koneksi database pusat dengan kredensial MySQL/MariaDB yang memiliki hak akses DDL (`CREATE` dan `GRANT`), sistem mengeksekusi perintah pembuatan database baru dengan karakter set `utf8mb4_unicode_ci`.  
4. **Migrasi Skema Tabel & Seeding Data Awal:**  
   * Sistem mengubah konfigurasi koneksi database *tenant* secara dinamis pada *runtime* Laravel ke nama database yang baru dibuat, melakukan pembersihan *cache* koneksi (`DB::purge`), dan menyambungkan ulang koneksi.  
   * Sistem menjalankan seluruh migrasi khusus direktori *tenant* (`database/migrations/tenant`) serta *seeder* data awal yang mencakup akun *owner* rental, master tarif standar PS4/PS5, dan templat halaman *default* untuk CMS *frontpage*.  
5. **Aktivasi Subdomain, Add-On, & Pengiriman Notifikasi:**  
   * Sistem memperbarui status *tenant* di `saas_central` menjadi *active* beserta *flag add-on* yang dibeli.  
   * Dengan konfigurasi Wildcard DNS (`*.domainkamu.com` di Cloudflare) dan Wildcard Virtual Host di Nginx, subdomain *tenant* langsung dapat diakses tanpa perlu me-*restart* *web server*.  
   * Sistem mengirimkan tautan *login* dan informasi kredensial akun melalui WhatsApp atau email kepada pelanggan.

## **3.4. Pendekatan Implementasi di Stack Laravel**

Berdasarkan kebutuhan dukungan *custom domain* dan fleksibilitas isolasi sistem, ditetapkan penggunaan package **stancl/tenancy v3** sebagai fondasi arsitektur multi-tenancy dengan pertimbangan teknis berikut:

* **Dukungan Fleksibel Subdomain & Custom Domain:** Mendukung secara *out-of-the-box* identifikasi *tenant* berbasis subdomain bawaan (`*.domainkamu.com`) maupun domain pribadi milik rental PS (contoh: `namarental.id`).  
* **Otomatisasi Siklus Hidup Database:** Otomatis menangani pembuatan (*creation*), migrasi skema tabel, *seeding*, dan penghapusan database *tenant* (*Database-per-Tenant*) saat alur *provisioning* dieksekusi.  
* **Isolasi Utuh Sumber Daya Sistem:** Mengisolasi *cache*, *session*, *queue*, dan direktori *storage filesystem* secara terpisah untuk mencegah kebocoran aset visual CMS maupun dokumen sensitif identitas penyewa Playbox.  
* **Kustomisasi Kolom Model Tenant:** Memanfaatkan method `getCustomColumns()` pada model Tenant sehingga kolom status langganan dan *feature flag add-on* (`has_cms`, `has_playbox`) tersimpan sebagai kolom SQL asli di tabel `tenants` untuk kemudahan query performa tinggi, sementara metadata tambahan tersimpan di kolom JSON `data`.

Untuk menjaga keandalan eksekusi antrean latar belakang, proses *worker* Laravel (`php artisan queue:work`) dijalankan di bawah manajemen **Supervisor** pada VPS agar selalu aktif dan otomatis melakukan *restart* apabila terjadi gangguan proses.

# **4\. Rancangan Skema Database (Database Schema)**

## **4.1. Skema Database Pusat (saas\_central)**

Database pusat menyimpan data master platform SaaS, pemetaan domain stancl/tenancy, paket langganan, status aktif *add-on*, serta transaksi pembayaran:

* **tenants:**`id` (string/slug PK), `business_name`, `owner_name`, `email`, `phone`, `plan_id` (FK), `status` (enum: pending, active, suspended), `has_cms` (boolean), `has_playbox` (boolean), `subscription_ends_at` (datetime), `grace_period_ends_at` (datetime nullable), `data` (JSON — menyimpan `tenancy_db_name` dan metadata stancl/tenancy), timestamps.  
* **domains:**`id` (bigint PK), `domain` (string unique — menyimpan subdomain maupun custom domain), `tenant_id` (string FK ke tenants.id), `is_primary` (boolean), `is_custom` (boolean), `ssl_status` (enum: pending, active, failed), timestamps.  
* **plans:**`id` (bigint PK), `name`, `slug`, `billing_cycle` (enum: monthly, yearly), `price` (decimal), `max_branches` (int nullable — 1 untuk Starter, 3 untuk Pro, null/unlimited untuk Business), `max_units` (int nullable — 10 untuk Starter, null/unlimited untuk Pro & Business), `max_operators` (int nullable — 2 untuk Starter, null/unlimited untuk Pro & Business), `allow_custom_domain` (boolean default true — aktif di seluruh paket), `allow_tv_control` (boolean default false — aktif di Paket Pro & Business), `include_addons` (boolean default false — true pada paket Business yang otomatis mendapat bundling CMS & Playbox), `is_active` (boolean), timestamps.  
* **addons:**`id` (bigint PK), `code` (enum: cms\_frontpage, playbox), `name`, `price_monthly` (decimal), `price_yearly` (decimal), `is_active` (boolean), timestamps.  
* **tenant\_addons:**`id` (bigint PK), `tenant_id` (string FK), `addon_id` (bigint FK), `is_included_in_plan` (boolean default false — menandai add-on gratis bawaan paket Business), `status` (enum: active, expired, cancelled), `auto_renew` (boolean default true), `starts_at` (datetime), `expires_at` (datetime), timestamps.  
* **invoices:**`id` (bigint PK), `invoice_number` (string unique), `tenant_id` (string FK), `plan_id` (bigint FK nullable), `invoice_type` (enum: initial\_registration, plan\_renewal, plan\_upgrade, addon\_purchase, addon\_renewal), `amount` (decimal), `status` (enum: pending, paid, expired, failed), `payment_gateway` (string), `payment_method` (string nullable), `external_reference` (string nullable), `checkout_url` (string nullable), `payload_items` (JSON), `paid_at` (datetime nullable), timestamps.

## **4.2. Skema Database Tenant (tenant\_\<namarental\>)**

Setiap *tenant* memiliki database terpisah dengan struktur tabel seragam untuk seluruh modul:

### **A. Pengguna, Cabang, & Manajemen Shift (Core & Laporan Akhir)**

* **branches:**`id`, `branch_code` (string), `name` (string), `address` (text nullable), `phone` (string nullable), `google_maps_embed` (text nullable), `operating_hours` (JSON nullable), `is_main` (boolean default false), `is_active` (boolean default true), timestamps.  
* **users:**`id`, `branch_id` (bigint FK nullable ke branches — null untuk Owner yang dapat mengakses semua cabang, wajib terisi untuk Branch Manager dan Operator), `name`, `email`, `phone`, `password`, `role` (enum: owner, branch\_manager, operator), `menu_permissions` (JSON nullable — menyimpan daftar hak akses menu granular per akun branch\_manager dan operator yang dapat dikelola langsung oleh Owner), `is_active` (boolean), timestamps.  
* **shifts:**`id`, `branch_id` (bigint FK ke branches), `user_id` (FK ke users), `opened_at` (datetime), `closed_at` (datetime nullable), `opening_cash` (decimal), `expected_cash` (decimal), `actual_cash` (decimal nullable), `discrepancy` (decimal nullable), `notes` (text nullable), `status` (enum: open, closed), timestamps.

### **B. Master Unit Konsol & Paket Tarif (Core Operasional)**

* **console\_categories:**`id`, `name` (PS3, PS4, PS5, VIP, PC Gaming, Sim Racing), `hourly_rate` (decimal), `description` (text nullable), `is_active` (boolean), timestamps.  
* **rental\_units:**`id`, `branch_id` (bigint FK ke branches), `category_id` (FK ke console\_categories), `unit_code` (string), `name` (string), `status` (enum: available, preparing, occupied, maintenance), `control_type` (enum: none, android\_tv\_agent, windows\_pc\_agent, esp8266\_ir, esp8266\_relay), `device_id` (string nullable), `pairing_pin` (string nullable), `pairing_expires_at` (datetime nullable), `offline_secret_key` (string nullable — kunci kriptografi lokal untuk validasi Offline Time-Token PIN saat 0% internet), `is_online` (boolean default false), `last_seen_at` (datetime nullable), `notes` (text nullable), timestamps.  
* **rental\_packages:** `id`, `category_id` (FK ke console\_categories), `name` (string), `package_type` (enum: regular, night), `duration_minutes` (int), `price` (decimal), `valid_from_time` (time nullable), `valid_until_time` (time nullable), `fixed_end_time` (time nullable), `is_active` (boolean), timestamps.

### **C. Transaksi Billing, Pindah Unit, F\&B, Stok Cabang, & Pengeluaran (Core & Laporan Akhir)**

* **rental\_sessions:**`id`, `branch_id` (bigint FK ke branches), `client_uuid` (uuid unique — kunci idempotency anti-duplikasi sinkronisasi offline), `invoice_code` (string unique), `shift_id` (FK ke shifts), `unit_id` (FK ke rental\_units), `package_id` (FK nullable ke rental\_packages), `billing_type` (enum: package, open\_billing), `payment_mode` (enum: prepaid, postpaid), `prep_started_at` (datetime nullable), `prep_checklist` (JSON nullable — status pengecekan kesiapan TV, konsol PS, dan stik pada fase persiapan), `customer_name` (string nullable), `started_at` (datetime), `scheduled_end_at` (datetime nullable), `ended_at` (datetime nullable), `paused_at` (datetime nullable), `paused_duration_minutes` (int default 0), `duration_minutes` (int), `rental_amount` (decimal), `fnb_amount` (decimal), `discount_amount` (decimal), `grand_total` (decimal), `payment_method` (enum: cash, qris, transfer), `payment_status` (enum: unpaid, paid), `status` (enum: preparing, active, paused, completed, cancelled), `is_offline_synced` (boolean default false — penanda audit transaksi yang dibuat saat offline), `created_by` (FK ke users), timestamps.  
* **session\_unit\_logs:**`id`, `session_id` (FK ke rental\_sessions), `from_unit_id` (FK ke rental\_units), `to_unit_id` (FK ke rental\_units), `moved_at` (datetime), `rate_difference` (decimal), `reason` (string nullable), timestamps.  
* **products:**`id`, `name` (string), `category` (enum: food, beverage, accessory), `price` (decimal), `stock` (int), `track_stock` (boolean), `is_active` (boolean), timestamps.  
* **session\_items:**`id`, `session_id` (FK ke rental\_sessions), `product_id` (FK ke products), `qty` (int), `unit_price` (decimal), `subtotal` (decimal), timestamps.  
* **fnb\_orders:**`id`, `branch_id` (bigint FK ke branches), `shift_id` (bigint FK ke shifts), `session_id` (bigint FK nullable ke rental\_sessions — null untuk penjualan walk-in), `order_code` (string unique), `total_amount` (decimal), `payment_method` (enum: cash, qris, transfer, bill\_to\_unit), `paid_amount` (decimal nullable), `change_amount` (decimal nullable), `payment_status` (enum: unpaid, paid), `created_by` (bigint FK ke users), timestamps.  
* **operational\_expenses:**`id`, `branch_id` (bigint FK ke branches), `shift_id` (FK nullable ke shifts), `user_id` (FK ke users), `category` (enum: electricity, fnb\_restock, maintenance, other), `description` (string), `amount` (decimal), `expense_date` (date), timestamps.  
* **branch\_product\_stocks:**`id`, `branch_id` (bigint FK ke branches), `product_id` (bigint FK ke products), `stock` (int), timestamps (untuk memisahkan stok produk F\&B di setiap lokasi cabang).  
* **branch\_transfers** (Fitur Eksklusif Paket Business): `id`, `transfer_code` (string unique), `from_branch_id` (bigint FK ke branches), `to_branch_id` (bigint FK ke branches), `item_type` (enum: product, console\_unit), `item_id` (bigint), `qty` (int), `notes` (text nullable), `status` (enum: pending, completed, cancelled), `created_by` (bigint FK ke users), timestamps.

### **D. Modul Add-On: Manajemen Sewa Keluar / Playbox (playbox\_\*)**

* **playbox\_units:**`id`, `branch_id` (bigint FK ke branches), `unit_code` (string), `name` (string), `console_type` (string), `daily_rate` (decimal), `weekly_rate` (decimal), `late_fee_per_hour` (decimal), `status` (enum: available, booked, rented, maintenance), `included_accessories` (JSON), timestamps.  
* **playbox\_bookings:** `id`, `branch_id` (bigint FK ke branches), `booking_code` (string unique), `shift_id` (FK nullable ke shifts), `playbox_unit_id` (FK ke playbox\_units), `customer_name` (string), `customer_phone` (string), `customer_address` (text), `identity_type` (enum: KTP, SIM, Pelajar), `identity_number` (string), `identity_photo_path` (string nullable), `delivery_type` (enum: pickup, delivery), `delivery_address` (text nullable), `delivery_fee` (decimal), `rent_start_at` (datetime), `rent_due_at` (datetime), `returned_at` (datetime nullable), `checklist_out` (JSON nullable), `checklist_in` (JSON nullable), `base_amount` (decimal), `late_fee_amount` (decimal), `damage_fee_amount` (decimal), `grand_total` (decimal), `payment_status` (enum: unpaid, dp, paid), `status` (enum: reserved, active, returned, overdue, cancelled), `condition_notes` (text nullable), timestamps.

### **E. Modul Add-On: CMS & Website Frontpage (cms\_\*)**

* **cms\_settings:**`id`, `site_title` (string), `tagline` (string nullable), `logo_path` (string nullable), `favicon_path` (string nullable), `hero_title` (string), `hero_subtitle` (text nullable), `hero_banner_path` (string nullable), `about_text` (text nullable), `whatsapp_number` (string nullable), `instagram_url` (string nullable), `address` (text nullable), `google_maps_embed` (text nullable), `operating_hours` (JSON nullable), `theme_color` (string), `seo_description` (text nullable), timestamps.  
* **cms\_catalogs:**`id`, `title` (string), `category` (enum: console, playbox, game), `price_label` (string nullable), `description` (text nullable), `image_path` (string nullable), `sort_order` (int), `is_published` (boolean), timestamps.  
* **cms\_galleries:**`id`, `title` (string), `image_path` (string), `caption` (string nullable), `sort_order` (int), `is_published` (boolean), timestamps.  
* **cms\_pages:**`id`, `slug` (string unique), `title` (string), `content` (longText), `is_published` (boolean), timestamps.

# **5\. Spesifikasi Detail Alur Bisnis Operasional**

## **5.1. Alur Bisnis Billing Unit PS (Core System)**

* **Fase Persiapan Unit (Preparing):** Sebelum timer billing dimulai, sesi dapat ditempatkan pada status `preparing` (mencatat `prep_started_at`) untuk memberi waktu operator menyiapkan perangkat (menyalakan TV/HDMI, menyiapkan konsol PS/game, dan mengecek stik/controller) melalui daftar periksa interaktif (`prep_checklist`) tanpa memotong durasi sewa pelanggan. Setelah seluruh perangkat siap, kasir menekan tombol "Mulai Billing Sekarang" untuk mengubah status menjadi `active` dan memulai perhitungan waktu (`started_at`).  
* **Mode Pembayaran Prepaid & Postpaid serta Bundling F\&B:** Saat memulai sesi billing (Paket Reguler maupun Paket Malam), kasir dapat memilih mode pembayaran Prepaid (bayar di muka) atau Postpaid (bayar di akhir) melalui kolom `payment_mode`. Pada saat inisiasi sesi maupun selama sesi berjalan, pelanggan dapat langsung memesan makanan/minuman (F\&B) sehingga biaya sewa (`rental_amount`) dan pesanan F\&B (`fnb_amount`) digabungkan menjadi satu tagihan (`grand_total`) yang dapat dibayarkan sekalian menggunakan Tunai, QRIS, atau Transfer.

### **A. Paket Reguler (Fixed Duration Package)**

* Pelanggan memilih paket berdurasi tetap yang terikat pada kategori konsol (misal: Paket 2 Jam PS4 atau Paket 3 Jam PS5).  
* Saat sesi dimulai (`started_at`), sistem otomatis menghitung waktu selesai (`scheduled_end_at` \= `started_at` \+ `duration_minutes`).  
* Sistem menampilkan peringatan visual/audio pada dashboard kasir pada T-10 menit dan T-0 menit sebelum waktu berakhir.  
* **Perpanjangan Sesi (Extend):** Kasir dapat menambahkan paket atau jam tambahan sebelum maupun saat waktu habis. Sistem memperbarui `scheduled_end_at` dan menambahkan biaya ke `rental_amount`.  
* **Kebijakan Pembayaran & Toleransi:** Mendukung mode bayar di muka (*prepaid*) maupun bayar di akhir (*postpaid*). Diberikan toleransi keterlambatan (*grace period*, misal 5 menit) setelah waktu habis; jika melewati batas toleransi tanpa konfirmasi berhenti, kelebihan waktu otomatis dihitung sebagai *overtime* berdasarkan tarif per jam kategori konsol terkait.

### **B. Paket Malam / Paket Begadang (Time-Window Package)**

* Paket malam memiliki tarif flat khusus yang terikat pada jendela waktu operasional tertentu (misal: pukul 22:00 – 06:00 atau 23:00 – 07:00).  
* **Validasi Jam Pemesanan:** Opsi paket malam hanya dapat dipilih pada rentang jam mulai yang diizinkan (misal mulai pukul 21:00 ke atas).  
* **Penentuan Waktu Berakhir Tetap:** Waktu selesai (`scheduled_end_at`) dikunci pada jam berakhir paket (misal pukul 06:00 keesokan harinya), sehingga pelanggan yang mulai lebih larut tetap berakhir pada jam tutup paket yang sama.  
* **Transisi Lintas Shift:** Pendapatan transaksi dicatat pada shift saat pembayaran diterima (`paid_at`), sementara status unit tetap *occupied* melewati pergantian shift malam ke shift pagi hingga sesi ditutup.

### **C. Open Billing (Main Bebas / Pascabayar)**

* Pelanggan bermain tanpa batas durasi awal (`package_id` \= null, `scheduled_end_at` \= null, `payment_status` \= unpaid) dengan penghitung waktu berjalan maju (*count-up*) sejak `started_at`.  
* **Rumus Perhitungan Biaya:** Tenant dapat memilih 2 metode kalkulasi di pengaturan rental:  
  * 1\. *Prorata Blok Menit dengan Minimum Charge:* Jam pertama dikenakan tarif 1 jam penuh (`hourly_rate`), lalu kelebihan menit setelah 60 menit pertama dihitung per blok waktu (misal kelipatan 15 menit dibulatkan ke atas).  
  * 2\. *Pembulatan Per Jam / Setengah Jam:* Setiap memasuki blok 30 menit atau 60 menit berikutnya langsung dikenakan tarif penuh blok tersebut.  
* **Fitur Jeda Sesi (Pause / Hold):** Apabila terjadi kendala teknis (listrik padam atau pergantian perangkat) atau istirahat yang disetujui kasir, status sesi diubah menjadi *paused*. Durasi jeda dicatat pada `paused_duration_minutes` agar tidak membebani tagihan pelanggan.

## **5.2. Mekanisme Perpindahan Unit Aktif (Move / Switch Unit)**

Digunakan saat pelanggan berpindah unit di tengah sesi aktif (misal pindah kategori PS4 ke PS5 atau karena kendala teknis unit asal):

* 1\. Kasir memilih aksi Pindah Unit pada sesi aktif dan menentukan unit tujuan yang berstatus *available*.  
* 2\. Sistem mengunci waktu perpindahan (`moved_at`), menghitung durasi terpakai di unit asal (t1), dan sisa durasi (t2).  
* 3\. **Penyesuaian Tarif (`rate_difference`):**  
  * *Kategori Sama:* Tidak ada selisih tarif (`rate_difference` \= 0); durasi dan tagihan tetap berjalan normal.  
  * *Upgrade Kategori (misal PS4 ke PS5):* Pada Open Billing, durasi t1 dikunci dengan tarif lama dan durasi setelah `moved_at` dihitung dengan tarif baru. Pada Paket Reguler, kasir dapat memilih opsi **Bayar Selisih Harga** untuk sisa durasi t2 atau **Konversi Sisa Durasi** secara proporsional sesuai rasio tarif tanpa tambah biaya.  
  * *Downgrade Kategori (misal PS5 ke PS4):* Sisa durasi dapat dikonversi menjadi lebih panjang atau diberikan penyesuaian diskon atas persetujuan kasir/owner.  
* 4\. Sistem menyimpan riwayat ke `session_unit_logs`, memperbarui `unit_id` pada `rental_sessions`, mengubah status unit lama menjadi *available* (atau *maintenance* jika rusak), dan mengubah status unit baru menjadi *occupied*.

## **5.3. Integrasi F\&B (POS Cepat), Kontrol Shift, & Kas Keluar**

* **Kasir F\&B (POS Cepat):** Mendukung dua skenario transaksi: pengiriman tagihan ke sesi bermain aktif (`bill_to_unit` yang otomatis menambah `fnb_amount` pada `rental_sessions` dan mencatat item ke `session_items`) maupun penjualan langsung/walk-in dengan pilihan metode pembayaran Tunai (dilengkapi kalkulasi uang diterima dan kembalian), QRIS, atau Transfer (tercatat di `fnb_orders` dan otomatis memotong stok cabang pada `branch_product_stocks` jika `track_stock` aktif).  
* **Pemisahan Alur Kontrol Shift & Kas Keluar:** Modul Kontrol Shift dan modul Kas Keluar dipisahkan secara navigasi dan alur kerja agar pencatatan lebih rapi, namun tetap tersinkronisasi secara real-time untuk perhitungan kas sistem (`expected_cash` \= `opening_cash` \+ total transaksi tunai shift \- total kas keluar tunai shift), input `actual_cash`, dan pencatatan selisih kas (`discrepancy`) ke dalam Laporan Akhir.

## **5.4. Operasional Sewa Keluar Playbox (Add-On Playbox)**

### **A. Siklus Status Unit & Transaksi**

* **Status Unit (`playbox_units`):** available \-\> booked \-\> rented \-\> available (atau maintenance).  
* **Status Transaksi (`playbox_bookings`):** reserved \-\> active \-\> returned / overdue \-\> cancelled.

### **B. Alur Operasional End-to-End**

* **1\. Reservasi & Validasi Bentrok Jadwal (reserved):**  
  * Admin memilih unit Playbox, menentukan waktu mulai (`rent_start_at`), dan durasi sewa (harian 24 jam atau mingguan) untuk mendapatkan waktu jatuh tempo (`rent_due_at`).  
  * Sistem memvalidasi agar tidak terjadi bentrok jadwal dengan pemesanan lain pada unit yang sama, termasuk menyertakan jeda waktu persiapan/pembersihan unit (*buffer time* 1–2 jam). Penyewa dapat membayar lunas atau uang muka (DP).  
* **2\. Verifikasi Identitas & Checklist Serah Terima (active):**  
  * Admin wajib mencatat data lengkap penyewa, jaminan identitas (KTP/SIM/Kartu Pelajar), dan mengunggah foto identitas/serah terima ke *storage tenant*.  
  * Admin melakukan **Checklist Kelengkapan Awal** (unit konsol, monitor portabel, jumlah stik, kabel HDMI, kabel power, tas) yang disimpan ke `checklist_out`.  
  * Jika menggunakan layanan antar (*delivery*), sistem menambahkan biaya antar (`delivery_fee`). Status transaksi berubah menjadi *active* dan unit menjadi *rented*.  
* **3\. Pemantauan Masa Sewa & Status Overdue:**  
  * Sistem menandai transaksi sebagai *overdue* secara otomatis apabila waktu saat ini melewati `rent_due_at` dan unit belum dikembalikan, serta menampilkan peringatan pengingat H-2 jam sebelum jatuh tempo.  
* **4\. Pengembalian Unit, Audit Fisik, & Kalkulasi Denda (returned):**  
  * Saat unit kembali, admin mencatat waktu kembali (`returned_at`) dan melakukan **Checklist Kelengkapan Akhir** (`checklist_in`) untuk membandingkan kondisi fisik dengan data saat serah terima.  
  * **Denda Keterlambatan (`late_fee_amount`):** Jika melewati toleransi keterlambatan (*grace period*, misal 30 menit), denda dihitung per jam keterlambatan dibulatkan ke atas dikalikan `late_fee_per_hour`.  
  * **Biaya Kerusakan/Kehilangan (`damage_fee_amount`):** Diinput apabila terdapat aksesoris yang hilang atau rusak beserta catatan di `condition_notes`.  
  * Setelah seluruh sisa tagihan dilunasi (`payment_status` \= paid), status transaksi ditutup menjadi *returned*, jaminan identitas dikembalikan kepada penyewa, dan status unit Playbox kembali menjadi *available*.  
* **5\. Pencatatan Menu Khusus History Sewa Playbox:** Seluruh transaksi Playbox berstatus `returned` dan `cancelled` otomatis tercatat pada menu khusus "History Sewa Playbox" berbasis DataTables yang menyajikan ringkasan pendapatan sewa, denda keterlambatan/kerusakan, serta modal perbandingan audit fisik `checklist_out` vs `checklist_in`.

## **5.5. Otomatisasi Kontrol TV & PC dari Dashboard (Jalur 1 — WebSocket Mandiri)**

### **A. Arsitektur Komunikasi Real-Time (Laravel Reverb)**

* Sistem menggunakan server WebSocket mandiri (**Laravel Reverb**) yang dijalankan di VPS pusat di bawah manajemen Supervisor tanpa ketergantungan maupun biaya kuota API pihak ketiga (Rp 0 biaya API per perangkat).  
* Backend Laravel menerapkan pola *Driver/Adapter* (`TvControlDriver`) yang menghubungkan tombol operasional kasir pada Menu 1 (Dashboard & Billing PS) langsung ke perangkat klien melalui *private WebSocket channel* (`tenant.{tenant_id}.unit.{unit_id}`).  
* Karena setiap perangkat klien membuka koneksi keluar (*outbound WebSocket* `wss://`) ke VPS pusat, kontrol unit berjalan tanpa batas jarak, tetap berfungsi pada jaringan Wi-Fi, router, atau ISP yang berbeda antara meja kasir dan area bermain, serta dapat mengontrol unit di dalam ruangan tertutup (*VIP Room*) tanpa hambatan firewall/NAT lokal.

### **B. Dukungan Perangkat Klien & Opsi Hemat TV LED Non-Android**

* **1\. Android TV / Google TV (`android_tv_agent` — Tanpa Alat Tambahan):** Aplikasi pendamping ringan (APK) yang menampilkan layar kunci penuh (*fullscreen lock screen* disertai banner promo dari CMS) saat unit berstatus *available*, *paused*, atau waktu habis (`T-0m`), dan otomatis membuka tampilan HDMI PS saat sesi dimulai.  
* **2\. TV LED Konvensional — Opsi 1 Termurah (`esp8266_ir`):** Menggunakan mikrokontroler Wi-Fi ESP8266 (Wemos D1 Mini, wajib Wi-Fi 2.4 GHz) dengan IR LED yang ditempel langsung pada sensor inframerah TV untuk memancarkan sinyal tombol *power* secara terarah tanpa risiko mengenai TV di sebelahnya.  
* **3\. TV LED Konvensional — Opsi 2 Praktis (`android_tv_agent` via STB Unlocked):** Menggunakan STB Android bekas/unlocked (seperti ZTE B860H / HG680P) pada port HDMI TV untuk menjalankan APK Android TV Agent yang sama persis beserta tampilan banner promo CMS.  
* **4\. TV LED Konvensional — Opsi 3 Universal (`esp8266_relay`):** Menggunakan modul ESP8266 \+ Relay 5V untuk memutus-sambung jalur daya adaptor DC TV/monitor secara halus untuk seluruh merek layar tanpa memerlukan kode remote IR.  
* **5\. PC Gaming / Sim Racing (`windows_pc_agent` — Tanpa Alat Tambahan):** Aplikasi desktop ringan (C\# .NET / Tauri) dengan mode *fullscreen kiosk lock* yang memblokir pintasan `Alt+Tab`, `Alt+F4`, `Windows Key`, dan `Task Manager` saat terkunci, serta menampilkan notifikasi *overlay* transparan pada peringatan `T-10m`.

### **C. Alur Pairing & Sinkronisasi Aksi Kasir**

* **Pairing Sekali di Awal:** Pada Menu 4 (Master Unit & Paket Tarif), admin menghasilkan 6 digit `pairing_pin` (berlaku 5 menit) lalu memasukkannya pada aplikasi/perangkat klien satu kali untuk mengikat `device_id`.  
* **Eksekusi Otomatis Operasional:** Tombol **Mulai Sesi** mengirim perintah `unlock` beserta timestamp `scheduled_end_at`; tombol **Pause/Jeda** mengirim perintah `lock_paused`; tombol **Extend** memperbarui `scheduled_end_at` di klien; dan saat waktu habis (`T-0m`) atau **Selesai & Bayar** sistem mengirim perintah `lock`.

### **D. Mekanisme Pengaman Anti-Putus Internet (Fail-Safe 4 Lapis)**

* **1\. Local Timer Fail-Safe:** Perangkat klien menyimpan nilai `scheduled_end_at` secara lokal saat sesi dimulai. Apabila koneksi Wi-Fi atau internet lokasi rental terputus di tengah permainan, penghitung waktu lokal pada Android TV Agent, Windows PC Agent, maupun firmware ESP8266 tetap berjalan dan **otomatis mengunci atau mematikan layar tepat saat waktu habis** tanpa menunggu sinyal dari server.  
* **2\. Auto-Reconnect & State Sync:** Begitu koneksi Wi-Fi pulih setelah terputus sementara, perangkat klien otomatis menyambung ulang ke Laravel Reverb dan memanggil API sinkronisasi status terakhir (`GET /api/client/unit-state`) untuk langsung mengeksekusi perubahan sesi (seperti *extend* atau *stop*) yang terjadi saat perangkat offline.  
* **3\. Heartbeat & Indikator Koneksi Real-Time:** Melalui mekanisme *heartbeat* WebSocket, kartu unit pada dashboard kasir menampilkan indikator status koneksi perangkat (`is_online` dan `last_seen_at`) sehingga kasir langsung mengetahui apabila ada unit yang Wi-Fi atau dayanya terputus sebelum sesi dimulai.  
* **4\. Tombol Fisik Darurat (Manual Override):** Boks modul ESP8266 dilengkapi tombol tekan fisik (*push button*) agar kasir tetap dapat menyalakan atau mematikan TV secara manual apabila terjadi gangguan internet ISP berkepanjangan.

## **5.6. Arsitektur Offline-First (0% Jaringan) & Mitigasi Mati Listrik**

### **A. Penanganan Kondisi Mati Listrik (Mass Pause & Perlindungan Timer)**

* **Jeda Massal Otomatis (Pause Massal):** Saat terjadi pemadaman listrik di lokasi rental, kasir dapat menekan tombol **Jeda Massal** pada dashboard (dapat diakses melalui ponsel dengan paket data maupun laptop ber-UPS) untuk menjeda seluruh sesi yang sedang berjalan (`status = paused`) secara serentak. Seluruh durasi mati listrik dicatat ke `paused_duration_minutes` dan otomatis ditambahkan ke `scheduled_end_at` saat sesi dilanjutkan kembali agar pelanggan tidak dirugikan.  
* **Sinkronisasi Ulang Perangkat Klien:** Begitu listrik menyala dan perangkat klien (*Android TV Agent*, *Windows PC Agent*, atau *ESP8266*) kembali terhubung ke Laravel Reverb, perangkat otomatis memanggil API sinkronisasi status untuk memperbarui waktu selesai terbaru.

### **B. Lapis 1 — Kasir Offline-First (PWA \+ IndexedDB \+ Auto-Sync)**

* **Caching Master Data Otomatis:** Aplikasi dashboard kasir dibangun sebagai *Progressive Web App* (PWA). Selama terhubung internet, *Service Worker* menyimpan aset antarmuka serta salinan master data terbaru (`rental_units`, `console_categories`, `rental_packages`, `products`, dan `users`) ke **IndexedDB** browser kasir.  
* **Antrean Transaksi Lokal (Local Mutation Queue):** Saat lokasi mengalami putus internet total (0% jaringan), indikator Topbar otomatis berubah menjadi **Mode Offline (Lokal)**. Kasir tetap dapat memulai sesi bermain baru, menambah pesanan F\&B, mencetak struk lokal via printer Bluetooth/USB, dan menerima pembayaran tunai. Setiap transaksi disimpan di IndexedDB dengan pengenal unik `client_uuid` (UUID v4) dan stempel waktu lokal (`offline_created_at`).  
* **Sinkronisasi Otomatis Saat Online (Background Sync):** Ketika koneksi internet pulih, sistem otomatis mengirimkan seluruh antrean transaksi lokal ke *endpoint* `/api/tenant/sync-offline` secara berurutan. Server memvalidasi `client_uuid` sebagai *idempotency key* untuk mencegah duplikasi data di database tenant.

### **C. Lapis 2 — Kontrol TV & PC Tanpa Internet Sama Sekali**

* **1\. Offline Time-Token PIN (0% Jaringan):** Saat proses *pairing* awal, server menanam `offline_secret_key` pada perangkat klien dan browser kasir. Ketika tidak ada internet maupun Wi-Fi, kasir men-generate **PIN 6-Digit** terenkripsi yang memuat informasi durasi sewa; PIN dimasukkan pada layar kunci TV/PC untuk membuka layar dan menjalankan hitung mundur lokal secara mandiri.  
* **2\. Fallback LAN Lokal (Wi-Fi Internal Tanpa Internet):** Jika internet ISP terputus tetapi router Wi-Fi lokal masih menyala, perangkat klien membuka *local WebSocket/HTTP listener* pada jaringan LAN (`192.168.x.x`) sehingga kasir di jaringan Wi-Fi yang sama tetap dapat mengunci atau membuka TV/PC secara lokal.  
* **3\. Tombol Fisik & AP Mode Darurat (ESP8266):** Boks modul ESP8266 dilengkapi tombol tekan fisik (*push button*) untuk kontrol manual serta mode Wi-Fi *Access Point* darurat (`192.168.4.1`) agar kasir dapat mengatur timer lokal melalui browser ponsel.

### **D. Lapis 3 — Pengamanan & Audit Transaksi Offline**

* **Monotonic Clock:** Penghitung mundur pada *Android TV Agent*, *Windows PC Agent*, dan *ESP8266* wajib menggunakan waktu *uptime* internal perangkat (`SystemClock.elapsedRealtime()` / `millis()`), bukan jam sistem operasi, sehingga perubahan jam perangkat tidak memengaruhi sisa waktu bermain.  
* **Penanda Audit (`is_offline_synced`):** Seluruh transaksi hasil sinkronisasi offline ditandai beserta selisih waktu pembuatan lokal dan waktu masuk ke server untuk keperluan audit Owner.  
* **Batas Maksimal Durasi Offline (Offline Grace Window 72 Jam):** Aplikasi kasir dapat berjalan dalam mode offline penuh maksimal selama 72 jam sejak koneksi terakhir ke server pusat sebelum mewajibkan verifikasi ulang status langganan.

## **5.7. Manajemen Multi-Cabang, Konsolidasi Lintas Cabang, & Transfer Stok**

* **Isolasi Operasional Per Cabang (`branch_id`):** Seluruh cabang milik satu tenant berada di dalam satu database tenant yang sama (`tenant_<namarental>`). Master kategori konsol (`console_categories`) dan katalog produk F\&B (`products`) dikelola terpusat agar standar merek seragam, sementara unit konsol, stok F\&B cabang (`branch_product_stocks`), transaksi billing, sewa Playbox, dan kas laci shift tercatat terpisah per cabang.  
* **Pemisahan Hak Akses Lintas Cabang:** Akun `operator` (Kasir) dan `branch_manager` (Manajer Cabang — eksklusif Paket Business) hanya dapat mengakses data cabang tempat mereka ditugaskan. Akun `owner` memiliki pengalih cabang (*Branch Switcher*) di *Topbar* untuk memantau operasional tiap cabang maupun melihat ringkasan gabungan.  
* **Laporan Konsolidasi & Transfer Stok Antar-Cabang (Eksklusif Paket Business):** Paket Business menyediakan laporan laba rugi konsolidasi yang membandingkan kinerja pendapatan, pengeluaran, dan utilisasi unit antar-cabang secara berdampingan, serta fitur mutasi/transfer stok F\&B maupun unit konsol cadangan antar-cabang (`branch_transfers`).  
* **Manajemen Hak Akses Menu Granular per Karyawan:** Owner dapat mengatur secara spesifik menu apa saja yang boleh diakses oleh setiap akun karyawan (`branch_manager` maupun `operator`) melalui matriks izin pada Master Karyawan & Akses (tersimpan di `users.menu_permissions`), dengan tetap menghormati isolasi cabang (`branch_id`), batasan kuota paket, dan status feature flag add-on.

# **6\. Struktur Paket Harga Langganan & Mekanisme Upgrade/Downgrade**

## **6.1. Struktur Paket Langganan Inti (Core Plans)**

Penentuan tingkat paket didasarkan pada jumlah cabang, batas kapasitas unit/operator pada paket awal, ketersediaan fitur **Otomatisasi Kontrol TV & PC (WebSocket)**, serta kelengkapan fitur kontrol jaringan/autopilot. Seluruh paket sudah mencakup 100% fitur operasional inti dan **Subdomain Gratis (`*.domainkamu.com`) \+ Custom Domain Pribadi (`namarental.id` / `.com`)**:

* **Paket Starter (Rental Pemula / 1 Lokasi):**  
  * Kuota Cabang: Maksimal 1 cabang (`max_branches = 1`).  
  * Kapasitas: Maksimal 10 unit konsol dan 2 akun operator/kasir.  
  * Fitur Utama: Operasional billing 1 lokasi, Mode Offline-First, dan Custom Domain pribadi *(tidak termasuk Otomatisasi Kontrol TV & PC via WebSocket)*.  
  * Harga: **Rp 99.000 / bulan** atau **Rp 990.000 / tahun** (hemat 2 bulan).  
* **Paket Pro (Rental Berkembang / Multi-Cabang):**  
  * Kuota Cabang: Hingga 3 cabang (`max_branches = 3`, membuka akses tambah cabang maksimal 3 lokasi).  
  * Kapasitas: Unlimited unit konsol dan unlimited akun operator/kasir.  
  * Fitur Utama: Seluruh fitur Starter ditambah **Otomatisasi Kontrol TV & PC (WebSocket)** (mendukung Android TV Agent, Windows PC Agent, serta perangkat keras terpisah seperti modul ESP8266 IR/Relay atau STB Android *unlocked* untuk TV LED non-Android) serta *Branch Switcher* untuk memantau dan mengelola laporan operasional terpisah per cabang.  
  * Harga: **Rp 199.000 / bulan** atau **Rp 1.990.000 / tahun** (hemat 2 bulan).  
* **Paket Business (Rental Jaringan / Autopilot Pusat):**  
  * Kuota Cabang: Unlimited cabang (`max_branches = null`).  
  * Kapasitas: Unlimited unit konsol dan unlimited akun operator/kasir.  
  * Fitur Eksklusif Skala Jaringan: Seluruh fitur Pro (termasuk **Otomatisasi Kontrol TV & PC via WebSocket**) ditambah **Laporan Laba Rugi Konsolidasi Lintas Cabang**, **Role `Manajer Cabang` (`branch_manager`)** dengan isolasi akses per lokasi, **Transfer Stok & Unit Antar-Cabang**, serta prioritas dukungan teknis.  
  * Bonus Modul Add-On: **Gratis Bundling Add-On (CMS Website Frontpage \+ Manajemen Sewa Keluar Playbox)** sudah termasuk di dalam paket (`include_addons = true`).  
  * Harga: **Rp 349.000 / bulan** atau **Rp 3.490.000 / tahun** (hemat 2 bulan).

## **6.2. Struktur Harga Modul Tambahan (Add-On)**

Modul add-on bersifat opsional dan dapat dibeli saat pendaftaran awal maupun diaktifkan di tengah masa langganan:

* **Add-On CMS & Website Frontpage (`cms_frontpage`):** Rp 49.000 / bulan atau Rp 490.000 / tahun *(Gratis pada Paket Business)*.  
* **Add-On Manajemen Sewa Keluar / Playbox (`playbox`):** Rp 59.000 / bulan atau Rp 590.000 / tahun *(Gratis pada Paket Business)*.  
* **Paket Bundling Add-On (CMS \+ Playbox):** Rp 89.000 / bulan atau Rp 890.000 / tahun (hemat Rp 19.000/bulan dibanding pembelian terpisah; *Gratis pada Paket Business*).

## **6.3. Mekanisme Upgrade & Downgrade Add-On**

### **A. Aktivasi / Upgrade Add-On di Tengah Siklus (Co-Terminus & Prorata)**

* Tanggal berakhir add-on (`tenant_addons.expires_at`) diselaraskan dengan tanggal berakhir paket utama (`tenants.subscription_ends_at`) agar seluruh tagihan perpanjangan berikutnya tergabung dalam satu invoice.  
* **Kalkulasi Prorata:** Biaya add-on dihitung proporsional berdasarkan sisa hari aktif paket utama dibagi 30 hari dikalikan harga bulanan add-on (dibulatkan ke atas). Jika sisa masa aktif kurang dari 7 hari, sistem menagihkan prorata sisa hari ditambah 1 siklus penuh berikutnya.  
* **Aktivasi Instan Tanpa Downtime:** Begitu webhook menerima pembayaran dengan `invoice_type` \= `addon_purchase`, sistem memperbarui status `tenant_addons` menjadi *active*, mengubah flag `has_cms` atau `has_playbox` menjadi `true` pada tabel `tenants`, dan menghapus cache konfigurasi tenant sehingga menu fitur langsung terbuka seketika.

### **B. Pembatalan / Downgrade Add-On (Soft-Lock & Retensi Data)**

* Tenant dapat menonaktifkan perpanjangan otomatis add-on (`auto_renew` \= `false`) kapan saja. Fitur tetap aktif hingga tanggal `expires_at` berakhir tanpa pengembalian dana (*non-refundable*).  
* **Kebijakan Retensi Data (Data Tidak Dihapus):** Ketika masa aktif add-on habis, scheduler harian mengubah flag `has_cms` atau `has_playbox` menjadi `false`, namun seluruh tabel (`cms_*` dan `playbox_*`) beserta datanya di database tenant tetap dipertahankan:  
  * *Add-On Playbox:* Pembuatan transaksi booking baru dikunci, namun transaksi Playbox yang masih berstatus active atau overdue tetap diizinkan menyelesaikan proses pengembalian unit.  
  * *Add-On CMS Frontpage:* Halaman editor CMS dikunci dan halaman publik frontpage dialihkan ke halaman informasi sementara; seluruh konten otomatis pulih apabila tenant mengaktifkan kembali add-on di kemudian hari.

## **6.4. Mekanisme Upgrade & Downgrade Paket Inti (Core Plans)**

* **Upgrade Paket (misal Starter ke Pro atau Pro ke Business):** Berlaku seketika setelah invoice (`invoice_type` \= `plan_upgrade`) dibayar. Tagihan dihitung berdasarkan selisih harga paket dikalikan rasio sisa hari aktif berjalan. Kuota cabang, unit, operator, serta fitur jaringan langsung terbuka otomatis. Fitur **Otomatisasi Kontrol TV & PC (WebSocket)** langsung terbuka otomatis saat upgrade dari Starter ke Pro. Apabila upgrade ke Paket Business, modul `CMS Frontpage` dan `Playbox` otomatis diaktifkan secara gratis (`is_included_in_plan = true`).  
* **Downgrade Paket (misal Pro ke Starter, atau Business ke Pro):** Dijadwalkan berlaku pada tanggal perpanjangan siklus berikutnya. Sistem menjalankan **validasi kapasitas cabang, unit, operator, dan fitur**:  
  * *Downgrade Pro ke Starter:* Owner wajib menonaktifkan/mengarsipkan cabang berlebih hingga tersisa maksimal 1 cabang, unit aktif maksimal 10 unit, dan akun operator maksimal 2 akun. Fitur **Otomatisasi Kontrol TV & PC (WebSocket)** akan dinonaktifkan (koneksi WebSocket perangkat klien diputus) saat siklus baru dimulai.  
  * *Downgrade Business ke Pro:* Owner wajib mengarsipkan cabang berlebih hingga maksimal 3 cabang, mengalihkan akun ber-role `branch_manager` menjadi `operator`, serta mengonfirmasi pembayaran add-on `CMS Frontpage` / `Playbox` apabila ingin tetap menggunakan modul tersebut setelah siklus baru berjalan.

## **6.5. Siklus Perpanjangan, Masa Tenggang (Grace Period), & Suspend**

* **1\. Notifikasi Pengingat:** Sistem mengirimkan pengingat otomatis via WhatsApp dan email pada H-7 dan H-3 sebelum `subscription_ends_at`.  
* **2\. Masa Tenggang (Grace Period H+3 Hari):** Apabila tagihan belum dibayar saat jatuh tempo, sistem memberikan masa tenggang 3 hari (`grace_period_ends_at`) agar operasional kasir yang sedang berjalan tidak terhenti mendadak.  
* **3\. Pembatasan Akses (Suspend):** Jika melewati masa tenggang tanpa pembayaran, status tenant berubah menjadi *suspended* dan akses dashboard dialihkan ke halaman pembayaran (*Billing Wall*). Status kembali *active* seketika setelah invoice perpanjangan dilunasi.

# **7\. Spesifikasi Desain Antarmuka (DESIGN.md Standard)**

## **7.1. Konsep Visual & Sistem Dual-Theme Switching**

Antarmuka aplikasi menerapkan sistem **Dual-Theme Switching** yang menggabungkan dua tema resmi dan dapat diganti secara instan (*real-time theme toggle*) oleh pengguna melalui tombol ikon di *topbar* (hanya menampilkan **ikon Matahari dan Bulan** tanpa teks label nama tema, tersimpan di `localStorage` dan sinkron dengan preferensi pengguna):

* **Clean Modern POS (Tema Terang — Default Aplikasi):** Menjadi tema default saat pertama kali dibuka, dirancang dengan tampilan bersih, terang, dan kontras tinggi layaknya sistem Point-of-Sale modern untuk operasional siang hari dengan pencahayaan ruangan tinggi.  
* **Console Lounge Dark (Tema Gelap — Tema Alternatif):** Dirancang khusus sebagai tema alternatif untuk kenyamanan mata operator/kasir pada ruangan rental PS yang cenderung redup atau operasional shift malam. Menggunakan latar belakang gelap pekat dengan kontras kartu yang tegas dan aksen biru elektrik/cyan.

## **7.2. Design Tokens & Palet Warna Baku**

Tabel berikut menyajikan perbandingan token CSS untuk kedua tema antarmuka:

| Token CSS | Console Lounge Dark | Clean Modern POS |
| :---- | :---- | :---- |
| `--bg-canvas` (Latar Utama) | `#0B0F19` | `#F8FAFC` |
| `--bg-surface` (Kartu & Kontainer) | `#111827` | `#FFFFFF` |
| `--bg-elevated` (Sidebar, Header, Modal) | `#1E293B` | `#F1F5F9` |
| `--border-subtle` (Garis Pembatas) | `#1F2937` | `#E2E8F0` |
| `--text-primary` (Teks Utama) | `#F8FAFC` | `#0F172A` |
| `--text-secondary` (Teks Sekunder) | `#94A3B8` | `#475569` |
| `--accent-primary` (Aksen Utama) | `#38BDF8` (Sky Cyan) | `#2563EB` (Royal Blue) |
| `--accent-secondary` (Aksen Sekunder) | `#818CF8` (Indigo) | `#4F46E5` (Indigo) |

**Warna Semantik Status Operasional (Konsisten di Kedua Tema):**

* **Preparing / Persiapan:** Cyan `#06B6D4` (digunakan saat unit sedang disiapkan TV, PS, dan stik sebelum timer mulai berjalan)  
* **Available / Siap Pakai:** Emerald `#10B981`  
* **Occupied / Sedang Main:** Blue `#3B82F6`  
* **Warning (Sisa Waktu ≤ 10 Menit):** Amber `#F59E0B` (disertai animasi indikator denyut/pulse)  
* **Overdue / Maintenance / Rusak:** Rose `#EF4444`  
* **Paused / Jeda Sementara:** Violet `#8B5CF6`

## **7.3. Tipografi & Aturan Angka Tabular**

* **Font Utama Antarmuka:** Menggunakan `Plus Jakarta Sans` (fallback `Inter`, `sans-serif`) untuk seluruh elemen navigasi, judul, formulir, dan tabel data.  
* **Font Angka & Kode (JetBrains Mono):** Wajib menggunakan properti CSS `font-variant-numeric: tabular-nums` pada seluruh *countdown timer* unit PS, penghitung *count-up* Open Billing, nominal mata uang Rupiah, kode unit (`TV-01`, `PBX-01`), dan kode invoice agar lebar digit tetap stabil saat detik berjalan.

## **7.4. Arsitektur Navigasi & Tata Letak Dashboard Tenant**

Tata letak menggunakan struktur *App Shell* responsif dengan **Sidebar Kiri Persisten** (dapat diciutkan di layar tablet/mobile) dan **Topbar Operasional**:  
**Struktur 5 Kelompok Navigasi Sidebar Expand/Collapse (17 Menu — Hak Akses Granular Dikelola Owner):** Setiap kelompok modul di sidebar dapat dilipat dan dibentangkan (expand/collapse) dengan indikator ikon chevron untuk efisiensi ruang layar, serta visibilitas setiap menu bagi karyawan dikendalikan oleh konfigurasi hak akses granular yang diatur Owner.

* **Kelompok 1 — Operasional Harian:**  
  * **1\. Dashboard & Billing PS:** Papan pantau unit konsol real-time (Live Card Grid), fase persiapan unit (checklist TV/PS/stik), mulai sesi dengan mode Prepaid/Postpaid \+ pesan F\&B sekalian bayar, extend, pindah unit, jeda (pause) & Jeda Massal Mati Listrik, kontrol kunci layar TV/PC, dan pembayaran.  
  * **2\. Kasir F\&B (POS Cepat):** Pemesanan makanan/minuman ke sesi bermain aktif (`bill_to_unit`) maupun penjualan langsung (walk-in) lengkap dengan pilihan metode pembayaran Tunai (dengan kalkulasi kembalian), QRIS, dan Transfer.  
  * **3\. History Transaksi:** Riwayat lengkap seluruh transaksi billing PS & F\&B selesai/batal berbasis DataTables, filter metode pembayaran, tipe billing, penanda audit sinkronisasi offline, serta cetak ulang struk digital.  
  * **4\. Kontrol Shift:** (Dipisahkan dari Kas Keluar) Buka/tutup shift kasir, pemantauan `expected_cash` vs `actual_cash` secara real-time, pencatatan `discrepancy`, dan tabel riwayat shift berbasis DataTables.  
  * **5\. Kas Keluar:** (Dipisahkan dari Kontrol Shift) Pencatatan dan daftar pengeluaran operasional harian per cabang dan shift berbasis DataTables yang otomatis terhubung ke perhitungan `expected_cash` pada Kontrol Shift.  
* **Kelompok 2 — Modul Add-On (dikendalikan Feature Flag `has_cms` & `has_playbox`):**  
  * **6\. Transaksi Sewa Playbox** (Badge: `ADD-ON`): Tampilan disamakan dengan Dashboard & Billing PS menggunakan Live Card Grid per unit Playbox, bilah ringkasan KPI status, filter status, timer hitung mundur/overdue, reservasi anti-bentrok, serah terima \+ jaminan identitas (KTP/SIM), checklist fisik, dan kalkulasi denda via Modal Dialog.  
  * **7\. History Sewa Playbox** (Badge: `ADD-ON`): Menu riwayat transaksi sewa Playbox (returned/cancelled) berbasis DataTables dengan ringkasan pendapatan sewa, akumulasi denda, serta modal perbandingan audit `checklist_out` vs `checklist_in`.  
  * **8\. CMS Website Frontpage** (Badge: `ADD-ON`): Pengaturan profil website publik, katalog konsol/game, galeri, halaman info, dan Custom Domain.  
* **Kelompok 3 — Master Data (Modul Tersendiri):**  
  * **9\. Master Cabang & Lokasi** (`branches`): CRUD lokasi cabang rental, alamat, peta Google Maps embed, nomor telepon, dan jam operasional masing-masing cabang.  
  * **10\. Master Kategori & Paket Tarif:** CRUD kategori konsol (`console_categories`) dan paket durasi reguler maupun paket malam (`rental_packages`).  
  * **11\. Master Unit PS & Perangkat:** CRUD unit konsol (`rental_units`), pengaturan `control_type` (Android TV, Windows PC, ESP8266), dan generate `pairing_pin` (pengaturan `control_type` dan `pairing_pin` hanya aktif pada Paket Pro & Business, terkunci pada Paket Starter).  
  * **12\. Master Produk & Stok F\&B:** CRUD katalog makanan, minuman, aksesoris, dan pengaturan stok (`products` & `branch_product_stocks`).  
  * **13\. Master Unit Playbox** (Badge: `ADD-ON`): CRUD unit Playbox portabel, tarif harian/mingguan, denda/jam, dan kelengkapan standar (`playbox_units`).  
  * **14\. Transfer Stok & Unit Antar-Cabang** (`branch_transfers` — Khusus Paket Business): Mutasi stok produk F\&B dan unit konsol cadangan antar-cabang dengan approval terpusat.  
  * **15\. Master Karyawan & Akses:** CRUD akun Owner, Manajer Cabang, dan Operator sesuai kuota paket sekaligus pengelolaan matriks hak akses tiap menu per karyawan oleh Owner (`users`).  
* **Kelompok 4 — Laporan & Analitik:**  
  * **16\. Laporan Keuangan & Analitik:** Menampilkan ringkasan kinerja dalam bentuk Card KPI (Total Omzet, Net Cashflow / Arus Kas Bersih, Pendapatan Billing PS, Pendapatan F\&B & Playbox, Total Kas Keluar, Ringkasan/Selisih Shift, dan Tingkat Utilisasi Unit), dilengkapi tabel rincian berbasis DataTables dan Laporan Konsolidasi Laba Rugi Lintas Cabang (Paket Business).  
* **Kelompok 5 — Pengaturan SaaS:**  
  * **17\. Profil & Langganan SaaS:** Pengaturan aturan billing/toleransi, status paket aktif, *custom domain*, kuota cabang, dan aktivasi/nonaktifkan *add-on*.  
* **Elemen Topbar Operasional:** Menampilkan indikator status koneksi (**Online** / **Mode Offline Lokal**), **Branch Switcher** (pengalih cabang aktif atau tampilan konsolidasi seluruh cabang bagi Owner), indikator shift berjalan, tombol ikon cepat **Switch Tema (Ikon Matahari / Bulan)**, tombol **Buka Website Frontpage**, serta menu profil pengguna.

## **7.5. Standar Desain Website Frontpage Tenant (Public CMS View)**

Website publik yang diakses pelanggan akhir melalui subdomain (`namarental.domainkamu.com`) maupun *custom domain* (`namarental.id`) mendukung penuh fitur **Multi-Cabang**. Apabila tenant memiliki lebih dari 1 cabang aktif, website publik menampilkan pemilih lokasi cabang (*Branch Selector*) untuk menampilkan tarif, ketersediaan unit konsol & Playbox, alamat, peta Google Maps, jam operasional, serta tombol CTA **Booking via WhatsApp** sesuai admin cabang yang dipilih. Struktur halaman utuh adalah sebagai berikut:

* **1\. Navbar Publik:** Logo dan nama rental, tautan navigasi bagian (*Beranda*, *Paket & Tarif*, *Sewa Playbox*, *Katalog Game*, *Galeri*, *Lokasi*), tombol switch tema terang/gelap, serta tombol CTA utama **Booking via WhatsApp**.  
* **2\. Hero Section:** Menampilkan `hero_title`, `hero_subtitle`, lencana status operasional real-time (*Buka Sekarang* / *Tutup* berdasarkan `operating_hours`), sorotan fasilitas utama, dan tombol CTA booking cepat.  
* **3\. Daftar Harga & Kategori Konsol (cms\_catalogs):** Kartu perbandingan kategori PS3, PS4, PS5, dan VIP Room lengkap dengan tarif per jam, paket hemat reguler, dan paket malam.  
* **4\. Etalase Sewa Keluar Playbox (playbox\_units & cms\_catalogs):** Bagian khusus (tampil otomatis saat `has_playbox` aktif) yang menampilkan paket sewa Playbox portabel (konsol \+ layar portabel \+ 2 stik), tarif harian/mingguan, status ketersediaan unit, dan tombol pesan langsung.  
* **5\. Katalog Game Unggulan & Galeri Fasilitas (cms\_galleries):** Daftar game populer yang terpasang di konsol serta galeri foto ruangan bermain.  
* **6\. Syarat Sewa, Jam Operasional, & Lokasi (cms\_settings & cms\_pages):** Rincian jam buka setiap hari, ringkasan syarat & ketentuan sewa (termasuk syarat jaminan identitas Playbox), alamat lengkap, peta lokasi, dan kontak media sosial.

## **7.6. Komponen UI Kritis & Aturan Interaksi**

* **Kartu Unit PS (Live Billing Card):** Menampilkan kode unit, kategori, nama pelanggan, timer monospasi besar, bilah progres durasi, indikator tagihan F\&B, indikator titik status koneksi klien (**Online** / **Offline**), lencana mode pembayaran **Prepaid / Postpaid**, dukungan tampilan **Fase Persiapan (preparing)** lengkap dengan checklist interaktif TV/PS/stik dan tombol "Mulai Billing Sekarang", tombol cepat **Kunci / Buka Layar TV** untuk pengujian koneksi maupun kontrol manual kasir, dan efek peringatan visual berkedip (*pulse*) berwarna Amber saat sisa waktu ≤ 10 menit (`T-10m`).  
* **Mekanisme Soft-Lock Add-On:** Apabila tenant belum mengaktifkan `has_cms` atau `has_playbox`, menu tetap ditampilkan di sidebar dengan indikator terkunci (`Add-On`) yang membuka dialog informasi aktivasi instan ketika diklik.  
* **Pola Formulir Create & Edit Berbasis Modal Dialog:** Seluruh aksi penambahan (*Create*) dan perubahan (*Edit*) data pada transaksi maupun seluruh sub-menu Master Data ditampilkan menggunakan **Modal Dialog terpusat** (bukan *slide-over drawer*), agar konteks tabel utama di belakang tetap terjaga dengan fokus input yang jelas.  
* **Kartu Unit Playbox (Live Playbox Card):** Menyamakan struktur visual dan interaksi dengan Kartu Unit PS menggunakan Live Card Grid, bilah ringkasan status KPI, filter status, timer hitung mundur/overdue berformat monospasi, indikator checklist kelengkapan fisik, dan aksi operasional berbasis Modal Dialog.  
* **Card KPI Laporan Keuangan & Sidebar Expand/Collapse:** Penyajian metrik keuangan utama dalam kartu KPI yang kontras dan responsif (Total Omzet, Net Cashflow, Billing, F\&B/Playbox, Kas Keluar, Shift, Utilisasi), serta navigasi sidebar dengan 5 kelompok modul yang dapat dilipat/dibentangkan secara interaktif.  
* **Standar Tabel Interaktif Berbasis DataTables:** Seluruh tampilan tabel data di sistem (History Transaksi, History Sewa Playbox, Riwayat Kontrol Shift, Kas Keluar, seluruh 7 menu Master Data, tabel konten CMS, dan tabel rincian Laporan Keuangan) wajib menggunakan DataTables.js v2 yang terintegrasi styling Tailwind CSS Dual-Theme dan angka tabular (JetBrains Mono). Backend menggunakan Yajra Laravel DataTables dengan Server-Side Processing (AJAX) yang otomatis ter-scope pada tenant dan branch\_id aktif, dilengkapi fitur live search, pengurutan multi-kolom, pilihan jumlah baris (10/25/50/100), pagination, filter toolbar (tanggal, cabang, status, metode bayar), ekstensi Responsive untuk tablet/mobile, serta tombol ekspor (CSV, Excel, PDF, Print) pada menu History dan Laporan. Ketika Mode Offline-First aktif, DataTables otomatis beralih ke mode Client-Side berbasis cache IndexedDB agar tetap fungsional tanpa koneksi internet.

# **8\. Standar Teknologi (Tech Stack)**

* **Frontend & Antarmuka:** Tailwind CSS & Dual-Theme UI System (Console Lounge Dark & Clean Modern POS)  
* **Frontend & Klien Kasir:** PWA, Service Worker & IndexedDB (Offline-First Engine)  
* **Backend Framework:** PHP / Laravel & stancl/tenancy v3 (Multi-Tenancy Engine)  
* **Database Engine:** MySQL / MariaDB (Arsitektur Central DB \+ Isolated Tenant DB)  
* **Queue & Process Management:** Laravel Queue Worker dikelola oleh Supervisor  
* **Web Server & Routing:** Nginx (Wildcard Server Block)  
* **DNS & Keamanan Jaringan:** Cloudflare (Wildcard DNS `*.domainkamu.com` & SSL)  
* **Payment Gateway:** Midtrans / Xendit / Tripay (Integrasi API & Webhook)  
* **Real-Time WebSocket & IoT Control:** Laravel Reverb (WebSocket Server) & Multi-Platform Client Agent (Android TV APK, Windows PC Agent, ESP8266 Firmware)  
* **Tabel Data & Grid Interaktif:** DataTables.js v2 (Tailwind CSS Dual-Theme, Responsive, Export Buttons) & Yajra Laravel DataTables (Server-Side Processing AJAX \+ Client-Side IndexedDB Fallback)

# **9\. Tahapan Pengembangan (Roadmap Standar)**

* **Fase 1 – Fondasi Multi-Tenancy & Automated Provisioning:** Perancangan skema database central dan tenant (selesai dirumuskan pada Versi 1.1), integrasi *payment gateway*, *webhook handler*, *queue worker provisioning* database menggunakan stancl/tenancy, serta konfigurasi *wildcard* subdomain dan SSL custom domain.  
* **Fase 2 – Pengembangan Modul Utama (Core System):** Implementasi sistem *billing timer* unit PS dengan fase persiapan unit (`preparing`) dan checklist TV/PS/stik, opsi mode pembayaran Prepaid/Postpaid serta pemesanan F\&B sekalian bayar, server WebSocket mandiri (Laravel Reverb) dan aplikasi klien kontrol TV/PC otomatis (Android TV Agent, Windows PC Agent, dan firmware ESP8266), implementasi Mode Offline-First (PWA \+ IndexedDB \+ Background Sync), fitur Jeda Massal Mati Listrik, Offline Time-Token PIN & Fallback LAN pada kontrol klien, POS F\&B cepat (Tunai \+ kembalian, QRIS, Transfer), pemisahan navigasi Kontrol Shift dan Kas Keluar, manajemen hak akses menu granular per karyawan oleh Owner, Card KPI Laporan Keuangan, dan integrasi DataTables server-side (Yajra DataTables) dengan fallback offline.  
* **Fase 3 – Pengembangan Add-On Manajemen Sewa Keluar (Playbox):** Implementasi antarmuka Live Card Grid Playbox bergaya Billing PS, manajemen inventaris Playbox, pencatatan identitas penyewa, jadwal pengiriman/pengembalian, perhitungan denda, serta menu khusus History Sewa Playbox berbasis DataTables.  
* **Fase 4 – Pengembangan Add-On CMS & Website Frontpage:** Implementasi editor konten profil rental, katalog paket dan *game*, galeri fasilitas, serta mekanisme dukungan *custom domain*.  
* **Fase 5 – Pengujian & Deployment Produksi:** Pengujian keamanan isolasi antar-*tenant*, simulasi pembayaran dan *provisioning* otomatis skala penuh, optimasi performa *server*, dan peluncuran sistem.

# **10\. Agenda Pembahasan & Penyesuaian Selanjutnya**

Bagian ini disiapkan sebagai catatan area teknis yang akan dirinci pada sesi diskusi lanjutan:

* Implementasi kode Webhook Payment Gateway dan alur *provisioning* otomatis menggunakan stancl/tenancy.  
* Konfigurasi Nginx Wildcard Server Block dan otomatisasi penerbitan SSL untuk Custom Domain pelanggan.  
* Spesifikasi protokol payload event WebSocket Laravel Reverb dan alur build Client Agent (Android TV APK & ESP8266).

