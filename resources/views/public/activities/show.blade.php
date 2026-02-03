@extends('layouts.public')

@section('title', $activity->title)

@section('content')
<div class="container my-5">
    <!-- Breadcrumb -->
  

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                @if($activity->photo)
                    <img src="{{ asset('storage/' . $activity->photo) }}" 
                         class="card-img-top" 
                         alt="{{ $activity->title }}"
                         style="max-height: 500px; object-fit: cover;">
                @endif
                
                <div class="card-body">
                    <h1 class="card-title">{{ $activity->title }}</h1>
                    
                    <div class="mb-3">
                        <span class="badge bg-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5z"/>
                            </svg>
                            {{ $activity->date->format('d F Y') }}
                        </span>
                    </div>

                    <h5 class="mt-4">Deskripsi Kegiatan</h5>
                    <p class="text-justify">{{ $activity->description }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">Rincian Pengeluaran</h5>
                </div>
                <div class="card-body">
                    @if($activity->expenses->count() > 0)
                        <ul class="list-group list-group-flush">
                            @foreach($activity->expenses as $expense)
                            <li class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <strong>{{ $expense->description }}</strong><br>
                                        <small class="text-muted">{{ $expense->date->format('d/m/Y') }}</small>
                                        
                                        @if($expense->receipt_photo)
                                        <br>
                                        <a href="{{ asset('storage/' . $expense->receipt_photo) }}" 
                                           target="_blank" 
                                           class="badge bg-info text-white mt-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M6.002 5.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                                                <path d="M2.002 1a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2h-12zm12 1a1 1 0 0 1 1 1v6.5l-3.777-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062L1.002 12V3a1 1 0 0 1 1-1h12z"/>
                                            </svg>
                                            Lihat Bukti
                                        </a>
                                        @endif
                                    </div>
                                    <div class="text-end">
                                        <strong class="text-danger">Rp {{ number_format($expense->amount, 0, ',', '.') }}</strong>
                                    </div>
                                </div>
                            </li>
                            @endforeach
                        </ul>

                        <div class="mt-3 p-3 bg-light rounded">
                            <div class="d-flex justify-content-between">
                                <strong>Total Pengeluaran:</strong>
                                <strong class="text-danger">Rp {{ number_format($activity->totalExpense(), 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    @else
                        <p class="text-muted mb-0">Belum ada pengeluaran untuk kegiatan ini.</p>
                    @endif
                </div>
            </div>

            <div class="mt-3">
                <a href="{{ route('public.activities') }}" class="btn btn-outline-secondary w-100">
                    ← Kembali ke Daftar Kegiatan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection