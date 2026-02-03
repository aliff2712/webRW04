@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    

    {{-- HEADER --}}
    <x-dashboard.section-header
        title="Dashboard Admin"
        subtitle="Selamat datang di panel administrasi RW 05"
    />

    {{-- SUMMARY --}}
    <div class="row g-3 mb-4">
        <x-dashboard.stat-card
            title="Total Kegiatan"
            :value="$totalActivities"
            color="primary"
        />

        <x-dashboard.stat-card
            title="Total Pemasukan"
            :value="'Rp '.number_format($totalIncome,0,',','.')"
            color="success"
        />

        <x-dashboard.stat-card
            title="Total Pengeluaran"
            :value="'Rp '.number_format($totalExpense,0,',','.')"
            color="danger"
        />

        <x-dashboard.stat-card
            title="Saldo Saat Ini"
            :value="'Rp '.number_format($balance,0,',','.')"
            color="info"
        />
    </div>

    {{-- BULAN INI --}}
    @php
        $diff = $thisMonthIncome - $thisMonthExpense;
        $diffColor = $diff >= 0 ? 'success' : 'danger';
    @endphp

    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row g-3 text-center">
                        <div class="col-md-4">
                            <x-dashboard.amount-badge
                                label="Pemasukan"
                                :amount="$thisMonthIncome"
                                color="success"
                            />
                        </div>
                        <div class="col-md-4">
                            <x-dashboard.amount-badge
                                label="Pengeluaran"
                                :amount="$thisMonthExpense"
                                color="danger"
                            />
                        </div>
                        <div class="col-md-4">
                            <x-dashboard.amount-badge
                                label="Selisih"
                                :amount="$diff"
                                :color="$diffColor"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-dashboard.recent-list
    title="Kegiatan Terbaru"
    :items="$recentActivities"
    color="primary"
    action="{{ route('admin.activities.index') }}"
    empty-message="Belum ada kegiatan"
>
    @foreach($recentActivities as $activity)
        <x-dashboard.recent-activity-item :activity="$activity" />
        @if(!$loop->last)<hr class="my-0">@endif
    @endforeach
</x-dashboard.recent-list>

<x-dashboard.recent-list
    title="5 Pemasukan Terakhir"
    :items="$recentIncomes"
    color="success"
    action="{{ route('admin.incomes.index') }}"
    empty-message="Belum ada pemasukan"
>
    @foreach($recentIncomes as $income)
        <x-dashboard.recent-income-item :income="$income" />
        @if(!$loop->last)<hr class="my-0">@endif
    @endforeach
</x-dashboard.recent-list>
<x-dashboard.recent-list
    title="5 Pengeluaran Terakhir"
    :items="$recentExpenses"
    color="danger"
    action="{{ route('admin.expenses.index') }}"
    empty-message="Belum ada pengeluaran"
>
    @foreach($recentExpenses as $expense)
        <x-dashboard.recent-expense-item :expense="$expense" />
        @if(!$loop->last)<hr class="my-0">@endif
    @endforeach
</x-dashboard.recent-list>


</div>
@endsection
