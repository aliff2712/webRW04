@extends('layouts.public')

@section('title', 'Halaman Tidak Ditemukan')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" fill="currentColor" class="text-muted" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                    <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                </svg>
            </div>
            <h1 class="display-1 fw-bold">404</h1>
            <h2 class="mb-4">Halaman Tidak Ditemukan</h2>
            <p class="lead text-muted mb-4">Maaf, halaman yang Anda cari tidak ada atau telah dipindahkan.</p>
            <div class="d-flex gap-3 justify-content-center">
                <a href="{{ route('public.index') }}" class="btn btn-primary">Kembali ke Beranda</a>
                <a href="{{ route('public.activities') }}" class="btn btn-outline-primary">Lihat Kegiatan</a>
            </div>
        </div>
    </div>
</div>
@endsection