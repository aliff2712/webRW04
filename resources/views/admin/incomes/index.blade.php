@extends('layouts.admin')

@section('title', 'Pemasukan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Pemasukan</h2>
        <p class="text-muted mb-0">Total: <strong>Rp {{ number_format($totalIncome, 0, ',', '.') }}</strong></p>
    </div>
    <a href="{{ route('admin.incomes.create') }}" class="btn btn-success">+ Tambah Pemasukan</a>
</div>

<div class="card">
    <div class="card-body">
        @if($incomes->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th style="width: 120px">Tanggal</th>
                            <th>Sumber</th>
                            <th>Keterangan</th>
                            <th style="width: 150px" class="text-end">Nominal</th>
                            <th style="width: 150px" class="text-end">Aksi</th>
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
                            <td class="text-end">
                                <a href="{{ route('admin.incomes.edit', $income) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.incomes.destroy', $income) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Yakin hapus pemasukan ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $incomes->links() }}
            </div>
        @else
            <div class="text-center py-5 text-muted">
                <p>Belum ada data pemasukan.</p>
                <a href="{{ route('admin.incomes.create') }}" class="btn btn-success">Tambah Pemasukan Pertama</a>
            </div>
        @endif
    </div>
</div>
@endsection