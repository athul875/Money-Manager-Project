<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        // Gunakan user login, atau ambil user pertama jika modul auth belum dipasang
        $userId = Auth::id() ?? User::first()?->id ?? 1;
        $currentMonth = now()->format('Y-m');

        // Ringkasan Saldo & Arus Kas Bulan Ini
        $totalBalance = Wallet::where('user_id', $userId)->sum('balance');

        $monthlyIncome = Transaction::where('user_id', $userId)
            ->where('type', 'income')
            ->whereYear('transaction_date', now()->year)
            ->whereMonth('transaction_date', now()->month)
            ->sum('amount');

        $monthlyExpense = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->whereYear('transaction_date', now()->year)
            ->whereMonth('transaction_date', now()->month)
            ->sum('amount');

        // Data Daftar Dompet, Transaksi Terbaru, & Anggaran Bulan Ini
        $wallets = Wallet::where('user_id', $userId)->get();

        $recentTransactions = Transaction::with('wallet')
            ->where('user_id', $userId)
            ->latest('transaction_date')
            ->latest('id')
            ->take(5)
            ->get();

        $budgets = Budget::where('user_id', $userId)
            ->where('month_year', $currentMonth)
            ->get();

        // Integrasi Public API Kurs Mata Uang (Cache 1 jam + Fallback aman)
        $exchangeRates = Cache::remember('idr_exchange_rates', 3600, function () {
            try {
                $response = Http::timeout(5)->get('https://open.er-api.com/v6/latest/IDR');
                if ($response->successful() && isset($response['rates'])) {
                    return [
                        'USD' => $response['rates']['USD'] ?? 0.000063,
                        'EUR' => $response['rates']['EUR'] ?? 0.000059,
                        'JPY' => $response['rates']['JPY'] ?? 0.0096,
                        'SGD' => $response['rates']['SGD'] ?? 0.000085,
                        'source' => 'Live API (open.er-api.com)',
                    ];
                }
            } catch (\Exception $e) {
                // Abaikan error koneksi dan gunakan data cadangan
            }

            return [
                'USD' => 0.000063,
                'EUR' => 0.000059,
                'JPY' => 0.0096,
                'SGD' => 0.000085,
                'source' => 'Offline Fallback',
            ];
        });

        return view('dashboard', compact(
            'totalBalance',
            'monthlyIncome',
            'monthlyExpense',
            'wallets',
            'recentTransactions',
            'budgets',
            'exchangeRates'
        ));
    }
}