@extends('layouts.admin')

@section('title', 'Pengeluaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Pengeluaran</h2>
        <p class="text-muted mb-0">Total: <strong>Rp {{ number_format($totalExpense, 0, ',', '.') }}</strong></p>
    </div>
    <a href="{{ route('admin.expenses.create') }}" class="btn btn-danger">+ Tambah Pengeluaran</a>
</div>

<div class="card">
    <div class="card-body">
        @if($expenses->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th style="width: 80px">Bukti</th>
                            <th style="width: 120px">Tanggal</th>
                            <th>Kegiatan</th>
                            <th>Keterangan</th>
                            <th style="width: 150px" class="text-end">Nominal</th>
                            <th style="width: 150px" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($expenses as $expense)
                        <tr>
                            <td>
                                @if($expense->receipt_photo)
                                    <img src="{{ asset('storage/' . $expense->receipt_photo) }}" 
                                         alt="Bukti" 
                                         class="img-thumbnail"
                                         style="width: 50px; height: 50px; object-fit: cover; cursor: pointer;"
                                         onclick="window.open('{{ asset('storage/' . $expense->receipt_photo) }}', '_blank')">
                                @else
                                    <span class="badge bg-secondary">No Photo</span>
                                @endif
                            </td>
                            <td>{{ $expense->date->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('admin.activities.show', $expense->activity) }}" class="text-decoration-none">
                                    {{ $expense->activity->title }}
                                </a>
                            </td>
                            <td>{{ $expense->description }}</td>
                            <td class="text-end text-danger">
                                <strong>Rp {{ number_format($expense->amount, 0, ',', '.') }}</strong>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.expenses.edit', $expense) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.expenses.destroy', $expense) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Yakin hapus pengeluaran ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $expenses->links() }}
            </div>
        @else
            <div class="text-center py-5 text-muted">
                <p>Belum ada data pengeluaran.</p>
                <a href="{{ route('admin.expenses.create') }}" class="btn btn-danger">Tambah Pengeluaran Pertama</a>
            </div>
        @endif
    </div>
</div>
@endsection