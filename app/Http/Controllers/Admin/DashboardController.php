<?php

namespace App\Http\Controllers\Admin;

use App\Models\Income;
use App\Models\Expense;
use App\Models\Activity;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Total keseluruhan
        $totalActivities = Activity::count();
        $totalIncome = Income::sum('amount');
        $totalExpense = Expense::sum('amount');
        $balance = $totalIncome - $totalExpense;

        // Bulan ini
        $thisMonthIncome = Income::whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('amount');
        
        $thisMonthExpense = Expense::whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('amount');

        // Statistik 3 bulan terakhir
        $monthlyStats = [];
        for ($i = 2; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyStats[] = [
                'month' => $date->format('F Y'),
                'income' => Income::whereMonth('date', $date->month)
                    ->whereYear('date', $date->year)
                    ->sum('amount'),
                'expense' => Expense::whereMonth('date', $date->month)
                    ->whereYear('date', $date->year)
                    ->sum('amount'),
            ];
        }

        // Kegiatan terbaru dengan total expense
        $recentActivities = Activity::withSum('expenses', 'amount')
            ->latest('date')
            ->take(5)
            ->get();

        // Top 5 kegiatan berdasarkan pengeluaran
        $topActivitiesByExpense = Activity::withSum('expenses', 'amount')
            ->orderBy('expenses_sum_amount', 'desc')
            ->take(5)
            ->get();

        // Transaksi terakhir
        $recentIncomes = Income::latest('date')->take(5)->get();
        $recentExpenses = Expense::with('activity')->latest('date')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalActivities',
            'totalIncome',
            'totalExpense',
            'balance',
            'thisMonthIncome',
            'thisMonthExpense',
            'monthlyStats',
            'recentActivities',
            'topActivitiesByExpense',
            'recentIncomes',
            'recentExpenses'
        ));
    }
}