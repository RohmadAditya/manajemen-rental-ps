<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use App\Jobs\ProvisionTenantJob;
use App\Models\Invoice;
use App\Services\Payment\SumopodPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhookPaymentController extends Controller
{
    public function handle(Request $request, SumopodPaymentService $paymentService): JsonResponse
    {
        $rawPayload = $request->getContent();
        $signature = $request->header('X-Sumopod-Signature') ?? $request->header('X-Callback-Token');

        if (!$paymentService->verifyWebhookSignature($rawPayload, $signature)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $invoiceNumber = $request->input('external_id') ?? $request->input('invoice_number');
        $status = strtolower((string) ($request->input('status') ?? ''));

        $invoice = Invoice::where('invoice_number', $invoiceNumber)->first();
        if (!$invoice) {
            return response()->json(['message' => 'Invoice not found'], 404);
        }

        // Idempotency guard: prevent duplicate provisioning
        if ($invoice->status === 'paid') {
            return response()->json(['message' => 'Already processed'], 200);
        }

        if (in_array($status, ['paid', 'settled', 'success'], true)) {
            $invoice->update([
                'status' => 'paid',
                'payment_method' => $request->input('payment_method', 'sumopod'),
                'paid_at' => now(),
            ]);

            if ($invoice->invoice_type === 'initial_registration') {
                ProvisionTenantJob::dispatch($invoice);
            }
        } elseif (in_array($status, ['expired', 'failed'], true)) {
            $invoice->update(['status' => $status]);
        }

        return response()->json(['status' => 'ok'], 200);
    }
}
