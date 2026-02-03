<?php

namespace App\Http\Controllers\Admin;

use App\Models\Income;
use App\Http\Requests\IncomeRequest;
use App\Http\Controllers\Controller;

class IncomeController extends Controller
{
    public function index()
    {
        $incomes = Income::latest('date')->paginate(15);
        $totalIncome = Income::sum('amount');
        
        return view('admin.incomes.index', compact('incomes', 'totalIncome'));
    }

    public function create()
    {
        return view('admin.incomes.create');
    }

    public function store(IncomeRequest $request)
    {
        Income::create($request->validated());

        return redirect()->route('admin.incomes.index')
            ->with('success', 'Pemasukan berhasil ditambahkan!');
    }

    public function edit(Income $income)
    {
        return view('admin.incomes.edit', compact('income'));
    }

    public function update(IncomeRequest $request, Income $income)
    {
        $income->update($request->validated());

        return redirect()->route('admin.incomes.index')
            ->with('success', 'Pemasukan berhasil diupdate!');
    }

    public function destroy(Income $income)
    {
        $income->delete();

        return redirect()->route('admin.incomes.index')
            ->with('success', 'Pemasukan berhasil dihapus!');
    }
}