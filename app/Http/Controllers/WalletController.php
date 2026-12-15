<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $wallets = Wallet::where('user_id', auth::id())->when($request->filled('search'), function ($query) use ($request) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")->orWhere('type', 'like', "%{$search}%");
            });
        })->latest()->get();

        return view('wallets.index', compact('wallets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('wallets.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'], 
            'type' => ['required', 'in:Bank,Cash,E-Wallet'], 
            'balance' => ['required', 'numeric', 'min:0'],
        ]);
        Wallet::create([
            'user_id' => Auth::id(),
            'nama' => $validated['nama'],
            'type' => $validated['type'],
            'balance' => $validated['balance'] ?? 0,
        ]);

        return redirect()->route('wallets.index')->with('success', 'Dompet baru berhasil ditambahkan.');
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
    public function edit(Wallet $wallet)
    {
        abort_if($wallet->user_id !== Auth::id(), 403);
        return view('wallets.edit', compact('wallet'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Wallet $wallet)
    {
        abort_if($wallet->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:Bank,Cash,E-Wallet'],
            'balance' => ['required', 'numeric', 'min:0'],
        ]);

        $wallet->update($validated);

        return redirect()->route('wallets.index')->with('success', 'Data dompet berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Wallet $wallet)
    {
        abort_if($wallet->user_id !== Auth::id(), 403);

        $wallet->delete();

        return redirect()->route('wallets.index')->with('success', 'Dompet berhasil dihapus.');
    }
}
