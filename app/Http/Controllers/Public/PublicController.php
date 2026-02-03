<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Income;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    public function index()
    {
        // Summary keuangan
        $totalIncome = Income::sum('amount');
        $totalExpense = Expense::sum('amount');
        $balance = $totalIncome - $totalExpense;
        
        // 3 Kegiatan terbaru
        $recentActivities = Activity::with(['expenses' => function ($query) {
            $query->select('activity_id', DB::raw('SUM(amount) as total'))
                  ->groupBy('activity_id');
        }])
        ->latest('date')
        ->limit(6)
        ->get();
        
        // Statistik
        $totalActivities = Activity::count();
        $currentMonth = now()->format('Y-m');
        
        $thisMonthIncome = Income::whereRaw('DATE_FORMAT(date, "%Y-%m") = ?', [$currentMonth])
            ->sum('amount');
            
        $thisMonthExpense = Expense::whereRaw('DATE_FORMAT(date, "%Y-%m") = ?', [$currentMonth])
            ->sum('amount');
        
        return view('public.index', compact(
            'totalIncome',
            'totalExpense',
            'balance',
            'recentActivities',
            'totalActivities',
            'thisMonthIncome',
            'thisMonthExpense'
        ));
    }
    
    public function activities()
    {
        // List semua kegiatan dengan pagination
        $activities = Activity::withCount(['expenses as total_expense' => function ($query) {
            $query->select(DB::raw('COALESCE(SUM(amount), 0)'));
        }])
        ->latest('date')
        ->paginate(12);
        
        return view('public.activities', compact('activities'));
    }
    
    public function activityDetail($id)
    {
        // Detail kegiatan dengan semua pengeluaran
        $activity = Activity::with('expenses')->findOrFail($id);
        
        return view('public.activity-detail', compact('activity'));
    }
    
    public function financialReport()
    {
        // Laporan keuangan lengkap
        $totalIncome = Income::sum('amount');
        $totalExpense = Expense::sum('amount');
        $balance = $totalIncome - $totalExpense;
        
        // Pemasukan (latest first)
        $incomes = Income::latest('date')->latest('created_at')->paginate(20, ['*'], 'incomes_page');
        
        // Pengeluaran grouped by activity
        $expensesByActivity = Activity::with(['expenses' => function ($query) {
            $query->latest('date');
        }])
        ->whereHas('expenses')
        ->withCount(['expenses as total_expense' => function ($query) {
            $query->select(DB::raw('COALESCE(SUM(amount), 0)'));
        }])
        ->latest('date')
        ->get();
        
        return view('public.financial-report', compact(
            'totalIncome',
            'totalExpense',
            'balance',
            'incomes',
            'expensesByActivity'
        ));
    }
}