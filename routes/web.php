<?php

use App\Http\Controllers\Central\RegistrationController;
use Illuminate\Support\Facades\Route;

foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->group(function () {
        Route::get('/', [RegistrationController::class, 'index'])->name('central.register');
        Route::post('/central/register', [RegistrationController::class, 'store'])->name('central.register.store');
        Route::get('/central/checkout/simulate/{invoiceNumber}', [RegistrationController::class, 'simulateCheckout'])->name('central.checkout.simulate');
        Route::post('/central/checkout/simulate/{invoiceNumber}', [RegistrationController::class, 'confirmSimulatedPayment'])->name('central.checkout.confirm');
        Route::get('/central/registration/success', [RegistrationController::class, 'success'])->name('central.registration.success');
    });
}
