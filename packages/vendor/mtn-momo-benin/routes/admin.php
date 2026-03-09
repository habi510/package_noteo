<?php

use Illuminate\Support\Facades\Route;
use Vendor\MtnMomoBenin\Http\Controllers\Admin\DashboardController;
use Vendor\MtnMomoBenin\Http\Controllers\Admin\TransactionController;
use Vendor\MtnMomoBenin\Http\Controllers\Admin\UserController;
use Vendor\MtnMomoBenin\Http\Controllers\Admin\PaymentLinkController;

// Routes du tableau de bord admin (protégées par middleware auth)
Route::name('mtn-admin.')->group(function () {

    // Dashboard principal
    Route::get('/', [DashboardController::class, 'index'])->name('index');

    // Transactions
    Route::prefix('transactions')->name('transactions.')->group(function () {
        Route::get('/', [TransactionController::class, 'index'])->name('index');
        Route::post('/{id}/refresh', [TransactionController::class, 'refresh'])->name('refresh');
        Route::get('/export', [TransactionController::class, 'export'])->name('export');
    });

    // Liens de paiement
    Route::prefix('links')->name('links.')->group(function () {
        Route::get('/', [PaymentLinkController::class, 'index'])->name('index');
        Route::get('/create', [PaymentLinkController::class, 'create'])->name('create');
        Route::post('/', [PaymentLinkController::class, 'store'])->name('store');
    });

    // Gestion des utilisateurs
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });
});
