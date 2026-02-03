<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Income;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;

class FinancialReportController extends Controller
{
    public function index()
    {
        // === SUMMARY ===
        $totalIncome  = Income::sum('amount');
        $totalExpense = Expense::sum('amount');
        $balance      = $totalIncome - $totalExpense;

        // === PEMASUKAN (GLOBAL, PAGINATED) ===
        // Menambahkan kolom source dan notes yang hilang
        $incomes = Income::select('date', 'amount', 'source', 'notes')
            ->latest('date')
            ->paginate(15, ['*'], 'income_page');

        // === PENGELUARAN PER KEGIATAN (dengan expenses detail) ===
        $expensesByActivity = Activity::with(['expenses' => function($query) {
                $query->select('activity_id', 'date', 'description', 'amount', 'receipt_photo')
                      ->latest('date');
            }])
            ->whereHas('expenses') // Hanya ambil activity yang punya expenses
            ->latest('date')
            ->get()
            ->map(function($activity) {
                // Hitung total expenses per activity secara manual
                $activity->total_expenses = $activity->expenses->sum('amount');
                return $activity;
            });

        return view('public.financial-report.index', compact(
            'totalIncome',
            'totalExpense',
            'balance',
            'incomes',
            'expensesByActivity'
        ));
    }
}