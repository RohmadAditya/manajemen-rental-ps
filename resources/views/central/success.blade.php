<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Aktivasi Berhasil — PlayRent SaaS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas text-primary flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-surface border border-subtle rounded-2xl p-6 space-y-4 shadow-lg text-center">
        <div class="w-12 h-12 rounded-2xl bg-emerald-500/15 text-emerald-600 mx-auto flex items-center justify-center font-extrabold text-xl">✓</div>
        <h1 class="text-xl font-extrabold">Tenant Berhasil Diaktifkan!</h1>
        <p class="text-xs text-secondary">Database terisolasi untuk <strong>{{ $invoice->payload_items['business_name'] ?? $invoice->tenant_id }}</strong> telah selesai dibuat dan di-seeding.</p>
        <div class="bg-elevated rounded-xl p-3 text-xs font-mono-tabular">
            Domain: <strong>{{ $domain }}</strong>
        </div>
        <a href="http://{{ $domain }}:8000/login" class="block w-full py-2.5 rounded-xl bg-accent text-white font-bold text-sm">
            Masuk ke Dashboard Tenant →
        </a>
    </div>
</body>
</html>
