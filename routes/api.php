<?php

use App\Http\Controllers\Central\WebhookPaymentController;
use Illuminate\Support\Facades\Route;

Route::post('/webhook/payment', [WebhookPaymentController::class, 'handle'])->name('api.webhook.payment');
