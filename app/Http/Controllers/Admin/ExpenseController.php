<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Expense::query();
        
        // Apply Filters
        if ($request->filled('month')) {
            $query->whereMonth('expense_date', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('expense_date', $request->year);
        }

        $expenses = $query->latest('expense_date')->paginate(15)->withQueryString();
        
        // Summary Calculations (Filter-aware)
        $totalExpenses = Expense::sum('amount');
        $todayExpenses = (clone $query)->whereDate('expense_date', now())->sum('amount');
        $monthExpenses = (clone $query)->whereMonth('expense_date', now()->month)
                                     ->whereYear('expense_date', now()->year)
                                     ->sum('amount');
        
        // Filtered Summary
        $filteredTotal = $query->sum('amount');

        // Get unique years for filter
        $years = Expense::selectRaw('YEAR(expense_date) as year')
                        ->distinct()
                        ->orderBy('year', 'desc')
                        ->pluck('year');

        return view('admin.expenses.index', compact(
            'expenses', 
            'totalExpenses', 
            'todayExpenses', 
            'monthExpenses', 
            'filteredTotal',
            'years'
        ));
    }

    public function create()
    {
        return view('admin.expenses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'expense_date' => 'required|date',
        ]);

        Expense::create($validated);

        return redirect()->route('admin.expenses.index')->with('success', 'Pengeluaran berhasil dicatat!');
    }

    public function edit(Expense $expense)
    {
        return view('admin.expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'expense_date' => 'required|date',
        ]);

        $expense->update($validated);

        return redirect()->route('admin.expenses.index')->with('success', 'Pengeluaran berhasil diperbarui!');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('admin.expenses.index')->with('success', 'Pengeluaran berhasil dihapus!');
    }
}
