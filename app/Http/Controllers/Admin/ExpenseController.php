<?php

namespace App\Http\Controllers\Admin;

use App\Models\Expense;
use App\Models\Activity;
use App\Http\Controllers\Controller;
use App\Http\Requests\ExpenseRequest;
use Illuminate\Support\Facades\Storage;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with('activity')->latest('date')->paginate(15);
        $totalExpense = Expense::sum('amount');
        
        return view('admin.expenses.index', compact('expenses', 'totalExpense'));
    }

    public function create()
    {
        $activities = Activity::orderBy('date', 'desc')->get();
        return view('admin.expenses.create', compact('activities'));
    }

    public function store(ExpenseRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('receipt_photo')) {
            $validated['receipt_photo'] = $request->file('receipt_photo')->store('receipts', 'public');
        }

        Expense::create($validated);

        return redirect()->route('admin.expenses.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan!');
    }

    public function edit(Expense $expense)
    {
        $activities = Activity::orderBy('date', 'desc')->get();
        return view('admin.expenses.edit', compact('expense', 'activities'));
    }

    public function update(ExpenseRequest $request, Expense $expense)
    {
        $validated = $request->validated();

        if ($request->hasFile('receipt_photo')) {
            if ($expense->receipt_photo) {
                Storage::disk('public')->delete($expense->receipt_photo);
            }
            $validated['receipt_photo'] = $request->file('receipt_photo')->store('receipts', 'public');
        }

        $expense->update($validated);

        return redirect()->route('admin.expenses.index')
            ->with('success', 'Pengeluaran berhasil diupdate!');
    }

    public function destroy(Expense $expense)
    {
        if ($expense->receipt_photo) {
            Storage::disk('public')->delete($expense->receipt_photo);
        }

        $expense->delete();

        return redirect()->route('admin.expenses.index')
            ->with('success', 'Pengeluaran berhasil dihapus!');
    }
}