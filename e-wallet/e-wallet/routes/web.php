<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;

// Public authentication pages.
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

// Every route in this group requires a signed-in user.
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [WalletController::class, 'index'])->name('dashboard');
    Route::get('/deposit', [WalletController::class, 'showDeposit'])->name('deposit');
    Route::post('/deposit', [WalletController::class, 'deposit'])->name('deposit.store');
    Route::get('/withdraw', [WalletController::class, 'showWithdraw'])->name('withdraw');
    Route::post('/withdraw', [WalletController::class, 'withdraw'])->name('withdraw.store');
    Route::get('/send', [WalletController::class, 'showSend'])->name('send');
    Route::post('/send', [WalletController::class, 'send'])->name('send.store');
    Route::get('/transactions', [WalletController::class, 'transactions'])->name('transactions');
    Route::delete('/transactions/{transaction}', [WalletController::class, 'destroyTransaction'])->name('transactions.destroy');
    Route::get('/qr', [WalletController::class, 'qr'])->name('qr');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/payment-methods', [WalletController::class, 'paymentMethods'])->name('payment-methods');

    // Admin-only pages are checked again inside the controller.
    Route::get('/admin', [AdminController::class, 'index'])->name('admin')->middleware('can:admin');
    Route::get('/admin/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit')->middleware('can:admin');
    Route::put('/admin/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update')->middleware('can:admin');
    Route::delete('/admin/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy')->middleware('can:admin');
});
