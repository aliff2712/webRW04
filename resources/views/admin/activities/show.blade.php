@extends('layouts.admin')

@section('title', 'Detail Kegiatan')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">{{ $activity->title }}</h4>
                <div>
                    <a href="{{ route('admin.activities.edit', $activity) }}" class="btn btn-sm btn-warning">Edit</a>
                    <a href="{{ route('admin.activities.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
                </div>
            </div>
            <div class="card-body">
                @if($activity->photo)
                    <img src="{{ asset('storage/' . $activity->photo) }}" 
                         alt="{{ $activity->title }}" 
                         class="img-fluid rounded mb-3"
                         style="max-height: 400px; width: 100%; object-fit: cover;">
                @endif

                <div class="mb-3">
                    <label class="text-muted small">Tanggal Kegiatan</label>
                    <p class="mb-0"><strong>{{ $activity->date->format('d F Y') }}</strong></p>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">Deskripsi</label>
                    <p>{{ $activity->description }}</p>
                </div>

                <hr>

                <h5 class="mb-3">Pengeluaran untuk Kegiatan Ini</h5>

                @if($activity->expenses->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Keterangan</th>
                                    <th class="text-end">Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($activity->expenses as $expense)
                                <tr>
                                    <td>{{ $expense->date->format('d/m/Y') }}</td>
                                    <td>{{ $expense->description }}</td>
                                    <td class="text-end">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-secondary">
                                <tr>
                                    <th colspan="2" class="text-end">Total Pengeluaran:</th>
                                    <th class="text-end">Rp {{ number_format($activity->totalExpense(), 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        Belum ada pengeluaran untuk kegiatan ini.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection