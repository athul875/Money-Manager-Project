<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class BudgetController extends Controller
{
    private array $categories = [
        'Makan & Minum',
        'Transportasi',
        'Tagihan',
        'Belanja',
        'Lainnya',
    ];

    public function index(Request $request)
    {
        $budgets = Budget::where('user_id', Auth::id())
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('category', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('month'), function ($query) use ($request) {
                $query->where('month_year', $request->month);
            })
            ->orderByDesc('month_year')
            ->latest()
            ->get();

        // Hitung realisasi pengeluaran tiap anggaran dari tabel transactions
        $budgets->each(function ($budget) {
            [$year, $month] = explode('-', $budget->month_year);

            $spent = Transaction::where('user_id', Auth::id())
                ->where('type', 'expense')
                ->where('category', $budget->category)
                ->whereYear('transaction_date', $year)
                ->whereMonth('transaction_date', $month)
                ->sum('amount');

            $budget->spent_amount = $spent;
            $budget->remaining_amount = $budget->limit_amount - $spent;
            $budget->percentage = $budget->limit_amount > 0
                ? round(($spent / $budget->limit_amount) * 100, 1)
                : 0;
        });

        return view('budgets.index', compact('budgets'));
    }

    public function create()
    {
        $categories = $this->categories;
        $defaultMonth = now()->format('Y-m');

        return view('budgets.create', compact('categories', 'defaultMonth'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => [
                'required',
                'string',
                Rule::in($this->categories),
                Rule::unique('budgets')->where(function ($query) use ($request) {
                    return $query->where('user_id', Auth::id())
                                 ->where('month_year', $request->month_year);
                }),
            ],
            'limit_amount' => ['required', 'numeric', 'min:0'],
            'month_year' => ['required', 'date_format:Y-m'],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'category.unique' => 'Anggaran untuk kategori ini pada bulan tersebut sudah ada.',
        ]);

        Budget::create([
            'user_id' => Auth::id(),
            'category' => $validated['category'],
            'limit_amount' => $validated['limit_amount'],
            'month_year' => $validated['month_year'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('budgets.index')
            ->with('success', 'Target anggaran berhasil ditambahkan.');
    }

    public function edit(Budget $budget)
    {
        abort_if($budget->user_id !== Auth::id(), 403);

        $categories = $this->categories;

        return view('budgets.edit', compact('budget', 'categories'));
    }

    public function update(Request $request, Budget $budget)
    {
        abort_if($budget->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'category' => [
                'required',
                'string',
                Rule::in($this->categories),
                Rule::unique('budgets')->where(function ($query) use ($request) {
                    return $query->where('user_id', Auth::id())
                                 ->where('month_year', $request->month_year);
                })->ignore($budget->id),
            ],
            'limit_amount' => ['required', 'numeric', 'min:0'],
            'month_year' => ['required', 'date_format:Y-m'],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'category.unique' => 'Anggaran untuk kategori ini pada bulan tersebut sudah ada.',
        ]);

        $budget->update([
            'category' => $validated['category'],
            'limit_amount' => $validated['limit_amount'],
            'month_year' => $validated['month_year'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('budgets.index')
            ->with('success', 'Target anggaran berhasil diperbarui.');
    }

    public function destroy(Budget $budget)
    {
        abort_if($budget->user_id !== Auth::id(), 403);

        $budget->delete();

        return redirect()
            ->route('budgets.index')
            ->with('success', 'Target anggaran berhasil dihapus.');
    }
}