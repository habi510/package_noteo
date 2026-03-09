<?php

use Illuminate\Support\Facades\Route;
use Vendor\MtnMomoBenin\Http\Controllers\PaymentController;
use Vendor\MtnMomoBenin\Http\Controllers\WebhookController;

// Routes publiques de paiement
Route::prefix('pay')->name('mtn-momo.payment.')->group(function () {
    Route::get('/{token}', [PaymentController::class, 'show'])->name('show');
    Route::post('/{token}', [PaymentController::class, 'process'])->name('process');
    Route::get('/{token}/status', [PaymentController::class, 'status'])->name('status');
    Route::get('/{token}/check-status', [WebhookController::class, 'checkStatus'])->name('check-status');
});

// Webhook MTN (pas de CSRF car appel externe)
Route::post('/mtn-momo/webhook', [WebhookController::class, 'handle'])
    ->name('mtn-momo.webhook')
    ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
