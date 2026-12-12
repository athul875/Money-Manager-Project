<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Demo
        $user = User::create([
            'name' => 'Budi Santoso',
            'email' => 'demo@moneyflow.test',
            'password' => Hash::make('password'),
        ]);

        // 2. Buat 3 Dompet Awal
        $bca = Wallet::create([
            'user_id' => $user->id,
            'nama' => 'BCA Utama',
            'type' => 'Bank',
            'balance' => 4500000,
        ]);

        $tunai = Wallet::create([
            'user_id' => $user->id,
            'nama' => 'Dompet Tunai',
            'type' => 'Cash',
            'balance' => 350000,
        ]);

        $gopay = Wallet::create([
            'user_id' => $user->id,
            'nama' => 'GoPay',
            'type' => 'E-Wallet',
            'balance' => 650000,
        ]);

        // 3. Buat Contoh Transaksi Bulan Ini (Langsung pakai string)
        $startOfMonth = now()->startOfMonth();

        $transactions = [
            [
                'wallet_id' => $bca->id,
                'title' => 'Gaji Bulanan',
                'category' => 'Gaji',
                'type' => 'income',
                'amount' => 5500000,
                'transaction_date' => $startOfMonth->copy(),
                'note' => 'Transfer gaji bulan ini',
            ],
            [
                'wallet_id' => $bca->id,
                'title' => 'Belanja Kebutuhan Bulanan',
                'category' => 'Belanja',
                'type' => 'expense',
                'amount' => 450000,
                'transaction_date' => $startOfMonth->copy()->addDays(2),
                'note' => 'Supermarket & kebutuhan rumah',
            ],
            [
                'wallet_id' => $bca->id,
                'title' => 'Tagihan Internet & Listrik',
                'category' => 'Tagihan',
                'type' => 'expense',
                'amount' => 400000,
                'transaction_date' => $startOfMonth->copy()->addDays(4),
                'note' => 'Pembayaran rutin bulanan',
            ],
            [
                'wallet_id' => $gopay->id,
                'title' => 'Makan Siang & Kopi',
                'category' => 'Makan & Minum',
                'type' => 'expense',
                'amount' => 150000,
                'transaction_date' => $startOfMonth->copy()->addDays(6),
                'note' => null,
            ],
            [
                'wallet_id' => $tunai->id,
                'title' => 'Isi Bensin & Parkir',
                'category' => 'Transportasi',
                'type' => 'expense',
                'amount' => 100000,
                'transaction_date' => $startOfMonth->copy()->addDays(8),
                'note' => null,
            ],
        ];

        foreach ($transactions as $trx) {
            Transaction::create(array_merge($trx, ['user_id' => $user->id]));
        }

        // 4. Buat Target Anggaran Bulan Ini (Pastikan teks kategori sama persis)
        $currentMonth = now()->format('Y-m');

        $budgets = [
            [
                'category' => 'Makan & Minum',
                'limit_amount' => 1000000,
                'description' => 'Batas makan harian & jajan',
            ],
            [
                'category' => 'Belanja',
                'limit_amount' => 500000,
                'description' => 'Kebutuhan rumah & perlengkapan',
            ],
            [
                'category' => 'Transportasi',
                'limit_amount' => 400000,
                'description' => 'BBM & transportasi harian',
            ],
        ];

        foreach ($budgets as $budget) {
            Budget::create(array_merge($budget, [
                'user_id' => $user->id,
                'month_year' => $currentMonth,
            ]));
        }
    }
}