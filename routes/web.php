<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WalletController;
use App\Models\Wallet;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('wallets', [WalletController::class, 'index'])->name('wallets.index');

    // Route::get('/wallets', function () {
    //     $wallets = Wallet::where('user_id', auth()->id())->get();
    //     return view('wallets.index', compact('wallets'));
    // })->name('wallet.index');
    Route::get('/wallets/create', function () {
        return view('wallets.create');
    })->name('wallets.create');
    Route::get('/wallets/{wallet}/edit', function (Wallet $wallet) {
        return view('wallets.edit', compact('wallet'));
    })->name('wallets.edit');

    Route::post('/wallets', fn () => redirect()->route('wallets.index'))->name('wallets.store');
    Route::put('/wallets/{wallet}', fn () => redirect()->route('wallets.index'))->name('wallets.update');
    Route::delete('wallets/{wallet}', fn () => redirect()->route('wallets.index'))->name('wallets.destroy');
});