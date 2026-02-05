@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<div class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">Selamat Datang di Website RW 04</h1>
        <p class="lead mb-4">Transparansi Keuangan & Kegiatan</p>
        <marquee behavior="scroll" direction="left" scrollamount="5" class="mb-4">
            <strong>Dari warga, Oleh Warga, Untuk Warga</strong>
        </marquee>
        <div class="d-flex gap-3 justify-content-center">
            <a href="{{ route('public.activities') }}" class="btn btn-light btn-lg">Lihat Kegiatan</a>
            <a href="{{ route('public.financial-report') }}" class="btn btn-outline-light btn-lg">Laporan Keuangan</a>
        </div>
    </div>
</div>

<!-- Summary Stats -->
<div class="container my-5">
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card stat-card text-center p-4">
                <div class="text-primary mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V2z"/>
                    </svg>
                </div>
                <h3 class="mb-1">{{ $totalActivities }}</h3>
                <p class="text-muted mb-0">Total Kegiatan</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card text-center p-4">
                <div class="text-success mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                        <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                    </svg>
                </div>
                <h5 class="mb-1">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h5>
                <p class="text-muted mb-0">Total Pemasukan</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card text-center p-4">
                <div class="text-danger mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                        <path d="M4 8a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 4 8z"/>
                    </svg>
                </div>
                <h5 class="mb-1">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h5>
                <p class="text-muted mb-0">Total Pengeluaran</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card text-center p-4">
                <div class="text-info mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M1 3a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1H1zm7 8a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/>
                        <path d="M0 5a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1V5z"/>
                    </svg>
                </div>
                <h5 class="mb-1">Rp {{ number_format($balance, 0, ',', '.') }}</h5>
                <p class="text-muted mb-0">Saldo Saat Ini</p>
            </div>
        </div>
    </div>
</div>

<!-- Bulan Ini -->
<div class="container my-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="card-title mb-4">Keuangan Bulan Ini ({{ now()->format('F Y') }})</h4>
            <div class="row text-center">
                <div class="col-md-4">
                    <div class="p-3 border rounded">
                        <h6 class="text-muted">Pemasukan</h6>
                        <h4 class="text-success">Rp {{ number_format($thisMonthIncome, 0, ',', '.') }}</h4>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border rounded">
                        <h6 class="text-muted">Pengeluaran</h6>
                        <h4 class="text-danger">Rp {{ number_format($thisMonthExpense, 0, ',', '.') }}</h4>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border rounded">
                        <h6 class="text-muted">Selisih</h6>
                        <h4 class="{{ ($thisMonthIncome - $thisMonthExpense) >= 0 ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format($thisMonthIncome - $thisMonthExpense, 0, ',', '.') }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Kegiatan Terbaru -->
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Kegiatan Terbaru</h2>
        <a href="{{ route('public.activities') }}" class="btn btn-outline-primary">Lihat Semua</a>
    </div>

    @if($recentActivities->count() > 0)
        <div class="row g-4">
            @foreach($recentActivities as $activity)
            <div class="col-md-4">
                <div class="card activity-card">
                    @if($activity->photo)
                        <img src="{{ asset('storage/' . $activity->photo) }}" 
                             class="card-img-top activity-img" 
                             alt="{{ $activity->title }}">
                    @else
                        <div class="activity-img bg-secondary d-flex align-items-center justify-content-center text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M6.002 5.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                                <path d="M2.002 1a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2h-12zm12 1a1 1 0 0 1 1 1v6.5l-3.777-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062L1.002 12V3a1 1 0 0 1 1-1h12z"/>
                            </svg>
                        </div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $activity->title }}</h5>
                        <p class="card-text text-muted">
                            <small>{{ $activity->date->format('d F Y') }}</small>
                        </p>
                        <p class="card-text">{{ Str::limit($activity->description, 80) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-danger">
                                Rp {{ number_format($activity->expenses->first()->amount ?? 0, 0, ',', '.') }}
                            </span>
                            <a href="{{ route('public.activity-detail', $activity->id) }}" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">Belum ada kegiatan.</div>
    @endif
</div>

<!-- CTA Section -->
<div class="bg-light py-5 my-5">
    <div class="container text-center">
        <h3 class="mb-3">Ingin Tahu Lebih Detail?</h3>
        <p class="text-muted mb-4">Lihat laporan keuangan lengkap dan semua kegiatan RW 04</p>
        <div class="d-flex gap-3 justify-content-center">
            <a href="{{ route('public.financial-report') }}" class="btn btn-primary btn-lg">Laporan Keuangan</a>
            <a href="{{ route('public.activities') }}" class="btn btn-outline-primary btn-lg">Semua Kegiatan</a>
        </div>
    </div>
</div>
@endsection