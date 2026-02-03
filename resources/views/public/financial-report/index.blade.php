@extends('layouts.public')

@section('title', 'Laporan Keuangan')

@section('content')
<div class="container my-5">
    <h1 class="mb-4">Laporan Keuangan RW 04</h1>

    <!-- Summary -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Pemasukan</h6>
                    <h3 class="text-success mb-0">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Pengeluaran</h6>
                    <h3 class="text-danger mb-0">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Saldo Saat Ini</h6>
                    <h3 class="text-info mb-0">Rp {{ number_format($balance, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Pemasukan -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Pemasukan</h4>
        </div>
        <div class="card-body">
            @if($incomes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Sumber</th>
                                <th>Keterangan</th>
                                <th class="text-end">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($incomes as $income)
                            <tr>
                                <td>{{ $income->date->format('d/m/Y') }}</td>
                                <td><strong>{{ $income->source }}</strong></td>
                                <td>{{ $income->notes ?? '-' }}</td>
                                <td class="text-end text-success">
                                    <strong>Rp {{ number_format($income->amount, 0, ',', '.') }}</strong>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                {{ $incomes->links() }}
            @else
                <p class="text-muted mb-0">Belum ada data pemasukan.</p>
            @endif
        </div>
    </div>

    <!-- Pengeluaran -->
    <div class="card shadow-sm">
        <div class="card-header bg-danger text-white">
            <h4 class="mb-0">Pengeluaran (Per Kegiatan)</h4>
        </div>
        <div class="card-body">
            @if($expensesByActivity->count() > 0)
                @foreach($expensesByActivity as $activity)
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="mb-0">
                            <a href="{{ route('public.activity-detail', $activity->id) }}" class="text-decoration-none">
                                {{ $activity->title }}
                            </a>
                        </h5>
                        <span class="badge bg-secondary">{{ $activity->date->format('d/m/Y') }}</span>
                    </div>

                    @if($activity->expenses->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Keterangan</th>
                                        <th>Bukti</th>
                                        <th class="text-end">Nominal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($activity->expenses as $expense)
                                    <tr>
                                        <td>{{ $expense->date->format('d/m/Y') }}</td>
                                        <td>{{ $expense->description }}</td>
                                        <td>
                                            @if($expense->receipt_photo)
                                                <a href="{{ asset('storage/' . $expense->receipt_photo) }}" 
                                                   target="_blank" 
                                                   class="badge bg-info text-decoration-none">
                                                    Lihat Bukti
                                                </a>
                                            @else
                                                <span class="badge bg-secondary">Tidak ada</span>
                                            @endif
                                        </td>
                                        <td class="text-end">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-secondary">
                                    <tr>
                                        <th colspan="3" class="text-end">Total:</th>
                                        <th class="text-end text-danger">
                                            <strong>Rp {{ number_format($activity->total_expenses, 0, ',', '.') }}</strong>
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <p class="text-muted small mb-0">Tidak ada detail pengeluaran untuk kegiatan ini.</p>
                    @endif
                </div>
                
                @if(!$loop->last)
                    <hr>
                @endif
                @endforeach
            @else
                <p class="text-muted mb-0">Belum ada data pengeluaran.</p>
            @endif
        </div>
    </div>
</div>
@endsection