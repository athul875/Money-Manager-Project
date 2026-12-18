<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Wallet;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    private array $categories = [
        'Makan & Minum', 
        'Transportasi',
        'Tagihan',
        'Belanja',
        'Gaji',
        'Lainnya',
    ];
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $userId = Auth::id() ?? User::first()?->id ?? 1;
        
        $transaction = Transaction::with('wallet')->where('user_id', Auth::id())
        ->when($request->filled('search'), function($query) use ($request) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")->orWhere('category', 'like', "%{$search}%")
                ->orWhere('note', 'like', "%{$search}%");
            });
        })->when($request->filled('type'), function ($query) use ($request) {
            $query->where('type', $request->type);
        })->latest('transaction_date')->latest('id')->get();

        $totalIncome = $transaction->where('type', 'income')->sum('amount');

        $totalExpense = $transaction->where('type', 'expense')->sum('amount');
        
        $netFlow = $totalIncome - $totalExpense;

        return view('transactions.index', compact('transaction', 'totalIncome', 'totalExpense', 'netFlow'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $wallets = Wallet::where('user_id', Auth::id())->orderBy('nama')->get();
        $categories = $this->categories;
        return view('transactions.create', compact('wallets', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'wallet_id' => [
                'required', Rule::exists('wallets', 'id')->where('user_id', Auth::id()),
            ],
            'type' => ['required', Rule::in(['income', 'expense'])],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', Rule::in($this->categories)],
            'amount' => ['required', 'numeric', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:1000'],
        ], [
            'wallet_id.exists' => 'Dompet yang dipilih tidak ditemukan.',
            'amount.in' => 'Nominal transaksi minimal Rp. 1.',
        ]);

        DB::transaction(function() use ($validated){
            $wallet = Wallet::where('user_id', Auth::id())->lockForUpdate()->findOrFail($validated['wallet_id']);

            Transaction::create([
                'user_id' => Auth::id(),
                'wallet_id' => $wallet->id,
                'type' => $validated['type'],
                'title' => $validated['title'],
                'category' => $validated['category'],
                'amount' => $validated['amount'],
                'transaction_date' => $validated['transaction_date'],
                'note' => $validated['note'] ?? null,
            ]);

            if($validated['type'] === 'income') {
                $wallet->increment('balance', (float) $validated['amount']);
            }else {
                $wallet->decrement('balance', (float) $validated['amount']);
            }
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil ditambahkan dan saldo dompet diperbarui.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        abort_if($transaction->user_id !== Auth::id(), 403);

        $wallets = Wallet::where('user_id', Auth::id())->orderBy('nama')->get();

        $categories = $this->categories;

        return view('transactions.edit', compact('transaction', 'wallets', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        abort_if($transaction->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'wallet_id' => [
                'required', Rule::exists('wallets', 'id')->where('user_id', Auth::id()),
            ],
            'type' => ['required', Rule::in(['income', 'expense'])],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', Rule::in($this->categories)],
            'amount' => ['required', 'numeric', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:1000'],
        ], [
            'wallet_id.exists' => 'Dompet yang dipilih tidak ditemukan.',
            'amount.in' => 'Nominal transaksi minimal Rp. 1.',
        ]);
    
        DB::transaction(function() use ($transaction, $validated) {
            $newWalletId = (int) $validated['wallet_id'];
            $WalletIds = collect([$transaction->wallet_id, $newWalletId])->unique()->sort()->values();

            $lockedWallets = Wallet::where('user_id', Auth::id())->whereIn('id', $WalletIds)->orderBy('id')->lockForUpdate()
                ->get()->keyBy('id');
            $oldWallet = $lockedWallets->get($transaction->wallet_id);
            $newWallet = $lockedWallets->get($newWalletId);

            if ($oldWallet) {
                if ($transaction->type === 'income') {
                    $oldWallet->decrement('balance', (float) $transaction->amount);
                }else {
                    $oldWallet->increment('balance', (float) $transaction->amount);
                }
            }

            $transaction->update([
                'wallet_id' => $newWallet->id,
                'type' => $validated['type'],
                'title' => $validated['title'],
                'category' => $validated['category'],
                'amount' => $validated['amount'],
                'transaction_date' => $validated['transaction_date'],
                'note' => $validated['note'] ?? null,
            ]);

            if ($validated['type'] === 'income') {
                $newWallet->increment('balance', (float) $validated['amount']);
            }else {
                $newWallet->decrement('balance', (float) $validated['amount']);
            }
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui dan saldo dompet disesuaikan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        abort_if($transaction->user_id !== Auth::id(), 403);

        DB::transaction(function() use ($transaction) {
            $wallet = Wallet::where('user_id', Auth::id())->lockForUpdate()->find($transaction->wallet_id);

            if($wallet) {
                if($transaction->type === 'income') {
                    $wallet->decrement('balance', (float) $transaction->amount);
                }else {
                    $wallet->increment('balance', (float) $transaction->amount);
                }
            }

            $transaction->delete();
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus dan saldo dompet dikembalikan.');
    }
}
