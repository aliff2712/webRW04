@extends('layouts.admin')

@section('title', 'Daftar Kegiatan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Daftar Kegiatan</h2>
    <a href="{{ route('admin.activities.create') }}" class="btn btn-primary">+ Tambah Kegiatan</a>
</div>

<div class="card">
    <div class="card-body">
        @if($activities->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th style="width: 80px">Foto</th>
                            <th>Judul Kegiatan</th>
                            <th style="width: 120px">Tanggal</th>
                            <th style="width: 150px">Total Pengeluaran</th>
                            <th style="width: 180px" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activities as $activity)
                        <tr>
                            <td>
                                @if($activity->photo)
                                    <img src="{{ asset('storage/' . $activity->photo) }}" 
                                         alt="Foto" 
                                         class="img-thumbnail"
                                         style="width: 60px; height: 60px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" 
                                         style="width: 60px; height: 60px; font-size: 12px;">
                                        No Image
                                    </div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $activity->title }}</strong><br>
                                <small class="text-muted">{{ Str::limit($activity->description, 60) }}</small>
                            </td>
                            <td>{{ $activity->date->format('d/m/Y') }}</td>
                            <td>Rp {{ number_format($activity->total_expense ?? 0, 0, ',', '.') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.activities.show', $activity) }}" class="btn btn-sm btn-info">Detail</a>
                                <a href="{{ route('admin.activities.edit', $activity) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.activities.destroy', $activity) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Yakin hapus kegiatan ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $activities->links() }}
            </div>
        @else
            <div class="text-center py-5 text-muted">
                <p>Belum ada kegiatan.</p>
                <a href="{{ route('admin.activities.create') }}" class="btn btn-primary">Tambah Kegiatan Pertama</a>
            </div>
        @endif
    </div>
</div>
@endsection