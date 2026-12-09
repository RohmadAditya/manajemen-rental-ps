<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Simulasi Checkout Sumopod — PlayRent SaaS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas text-primary flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-surface border border-subtle rounded-2xl p-6 space-y-4 shadow-lg text-center">
        <div class="text-xs font-bold uppercase tracking-wider text-accent">Sumopod Payment Sandbox</div>
        <h1 class="text-lg font-extrabold font-mono-tabular">{{ $invoice->invoice_number }}</h1>
        <div class="bg-elevated rounded-xl p-4 space-y-1 text-xs">
            <div class="text-secondary">Total Tagihan</div>
            <div class="text-2xl font-extrabold font-mono-tabular">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</div>
        </div>
        <p class="text-xs text-secondary">Mode pengembangan lokal (<code>SUMOPOD_API_KEY</code> belum diisi). Klik tombol di bawah untuk mensimulasikan webhook pembayaran berhasil dan memicu pembuatan database tenant.</p>
        <form method="POST" action="{{ route('central.checkout.confirm', $invoice->invoice_number) }}">
            @csrf
            <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 text-white font-bold text-sm hover:bg-emerald-700">
                Simulasikan Bayar Lunas & Provision Tenant
            </button>
        </form>
    </div>
</body>
</html>
