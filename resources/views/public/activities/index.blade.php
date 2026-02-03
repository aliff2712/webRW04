@extends('layouts.public')

@section('title', 'Daftar Kegiatan')

@section('content')
<div class="container my-5">
    <h1 class="mb-4">Semua Kegiatan RW 04</h1>

    @if($activities->count() > 0)
        <div class="row g-4">
            @foreach($activities as $activity)
            <div class="col-md-4">
                <div class="card activity-card h-100">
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
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $activity->title }}</h5>
                        <p class="card-text text-muted">
                            <small>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5z"/>
                                </svg>
                                {{ $activity->date->format('d F Y') }}
                            </small>
                        </p>
                        <p class="card-text flex-grow-1">{{ Str::limit($activity->description, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="badge bg-danger">
                                Pengeluaran: Rp {{ number_format($activity->expenses->first()->amount ?? 0, 0, ',', '.') }}
                            </span>
                            <a href="{{ route('public.activity-detail', $activity->id) }}" class="btn btn-sm btn-primary">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-5">
            {{ $activities->links() }}
        </div>
    @else
        <div class="alert alert-info">
            <h5>Belum Ada Kegiatan</h5>
            <p class="mb-0">Saat ini belum ada kegiatan yang terdaftar.</p>
        </div>
    @endif
</div>
@endsection