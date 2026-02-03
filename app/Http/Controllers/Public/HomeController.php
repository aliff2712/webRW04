<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Income;
use App\Models\Expense;

class HomeController extends Controller
{
    public function index()
    {
        $totalIncome  = Income::sum('amount');
        $totalExpense = Expense::sum('amount');
        $balance      = $totalIncome - $totalExpense;

        $totalActivities = Activity::count();

        $currentMonth = now()->format('Y-m');

        $thisMonthIncome = Income::whereRaw('DATE_FORMAT(date, "%Y-%m") = ?', [$currentMonth])
            ->sum('amount');

        $thisMonthExpense = Expense::whereRaw('DATE_FORMAT(date, "%Y-%m") = ?', [$currentMonth])
            ->sum('amount');

        $recentActivities = Activity::withSum('expenses', 'amount')
            ->latest('date')
            ->limit(6)
            ->get();

        return view('public.index', compact(
            'totalIncome',
            'totalExpense',
            'balance',
            'totalActivities',
            'thisMonthIncome',
            'thisMonthExpense',
            'recentActivities'
        ));
    }
}
