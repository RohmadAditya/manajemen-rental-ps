<?php

namespace App\Services\Payment;

use App\Models\Invoice;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SumopodPaymentService
{
    public function createCheckout(Invoice $invoice, array $customer): array
    {
        $baseUrl = rtrim(config('services.sumopod.base_url', env('SUMOPOD_BASE_URL', 'https://api.sumopod.com')), '/');
        $apiKey = env('SUMOPOD_API_KEY');

        // Fallback mock checkout URL when API key is not configured in local dev
        if (empty($apiKey)) {
            $mockUrl = url("/central/checkout/simulate/{$invoice->invoice_number}");
            $invoice->update([
                'external_reference' => 'SUMO-DEV-' . $invoice->invoice_number,
                'checkout_url' => $mockUrl,
            ]);

            return [
                'checkout_url' => $mockUrl,
                'external_reference' => $invoice->external_reference,
            ];
        }

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->post("{$baseUrl}/v1/invoices", [
                'external_id' => $invoice->invoice_number,
                'amount' => (int) round($invoice->amount),
                'currency' => 'IDR',
                'customer' => [
                    'name' => $customer['name'] ?? 'Owner',
                    'email' => $customer['email'] ?? '',
                    'phone' => $customer['phone'] ?? '',
                ],
                'callback_url' => url('/api/webhook/payment'),
                'success_redirect_url' => url('/central/registration/success?invoice=' . $invoice->invoice_number),
            ]);

        if ($response->failed()) {
            Log::error('Sumopod createCheckout failed', ['body' => $response->body()]);
            throw new \RuntimeException('Gagal membuat tagihan pembayaran ke Sumopod.');
        }

        $data = $response->json();
        $invoice->update([
            'external_reference' => $data['id'] ?? $data['reference'] ?? null,
            'checkout_url' => $data['checkout_url'] ?? $data['payment_url'] ?? null,
        ]);

        return $data;
    }

    public function verifyWebhookSignature(string $rawPayload, ?string $signature): bool
    {
        $secret = env('SUMOPOD_WEBHOOK_SECRET');
        if (empty($secret)) {
            return app()->environment('local');
        }

        if (empty($signature)) {
            return false;
        }

        $expected = hash_hmac('sha256', $rawPayload, $secret);
        return hash_equals($expected, $signature);
    }
}
