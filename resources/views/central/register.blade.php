<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Daftar Tenant Baru — PlayRent SaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas text-primary py-10 px-4">
    <div class="max-w-3xl mx-auto space-y-6">
        <div class="text-center space-y-2">
            <h1 class="text-3xl font-extrabold tracking-tight">PlayRent SaaS</h1>
            <p class="text-sm text-secondary">Platform Manajemen Rental PlayStation Multi-Tenant • Database Terisolasi</p>
        </div>

        @if ($errors->any())
            <div class="bg-rose-500/10 border border-rose-500/30 text-rose-600 rounded-2xl p-4 text-xs space-y-1">
                @foreach ($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('central.register.store') }}" class="bg-surface border border-subtle rounded-2xl p-6 space-y-5 shadow-sm">
            @csrf
            <h2 class="font-bold text-base border-b border-subtle pb-3">1. Identitas Rental & Akun Owner</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-semibold mb-1">Nama Rental / Usaha</label>
                    <input type="text" name="business_name" value="{{ old('business_name') }}" required class="app-input" placeholder="Arena PlayStation Sidoarjo" />
                </div>
                <div>
                    <label class="block font-semibold mb-1">Subdomain Unik</label>
                    <input type="text" name="subdomain" value="{{ old('subdomain') }}" required class="app-input font-mono-tabular" placeholder="arenaps" />
                </div>
                <div>
                    <label class="block font-semibold mb-1">Nama Owner</label>
                    <input type="text" name="owner_name" value="{{ old('owner_name') }}" required class="app-input" />
                </div>
                <div>
                    <label class="block font-semibold mb-1">No. WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required class="app-input font-mono-tabular" placeholder="081234567890" />
                </div>
                <div>
                    <label class="block font-semibold mb-1">Email Login</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="app-input" />
                </div>
                <div>
                    <label class="block font-semibold mb-1">Password</label>
                    <input type="password" name="password" required class="app-input" />
                </div>
            </div>

            <h2 class="font-bold text-base border-b border-subtle pb-3 pt-2">2. Pilih Paket Langganan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                @foreach ($plans as $plan)
                    <label class="flex items-start gap-3 p-3.5 rounded-xl border border-subtle bg-elevated/40 cursor-pointer hover:border-blue-500">
                        <input type="radio" name="plan_id" value="{{ $plan->id }}" {{ $loop->first ? 'checked' : '' }} class="mt-1 accent-blue-600" />
                        <div>
                            <div class="font-bold text-sm">{{ $plan->name }} ({{ $plan->billing_cycle === 'yearly' ? 'Tahunan' : 'Bulanan' }})</div>
                            <div class="font-mono-tabular font-extrabold text-accent mt-0.5">Rp {{ number_format($plan->price, 0, ',', '.') }}</div>
                            <div class="text-[11px] text-secondary mt-1">
                                {{ $plan->max_branches ? "Maks {$plan->max_branches} Cabang" : 'Unlimited Cabang' }} •
                                {{ $plan->allow_tv_control ? 'Kontrol TV WebSocket' : 'Tanpa Kontrol TV' }}
                                {{ $plan->include_addons ? '• Gratis CMS & Playbox' : '' }}
                            </div>
                        </div>
                    </label>
                @endforeach
            </div>

            <h2 class="font-bold text-base border-b border-subtle pb-3 pt-2">3. Modul Add-On Opsional (Gratis di Paket Business)</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                @foreach ($addons as $addon)
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-subtle cursor-pointer">
                        <input type="checkbox" name="addons[]" value="{{ $addon->code }}" class="accent-blue-600" />
                        <div>
                            <div class="font-bold">{{ $addon->name }}</div>
                            <div class="font-mono-tabular text-secondary">Rp {{ number_format($addon->price_monthly, 0, ',', '.') }}/bln</div>
                        </div>
                    </label>
                @endforeach
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-accent text-white font-bold text-sm hover:opacity-90 transition">
                Lanjutkan Pembayaran via Sumopod →
            </button>
        </form>
    </div>
</body>
</html>
