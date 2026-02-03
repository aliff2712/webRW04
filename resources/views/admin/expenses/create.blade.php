@extends('layouts.admin')

@section('title', 'Tambah Pengeluaran')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Tambah Pengeluaran</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.expenses.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="activity_id" class="form-label">Kegiatan <span class="text-danger">*</span></label>
                        <select class="form-select @error('activity_id') is-invalid @enderror" 
                                id="activity_id" 
                                name="activity_id" 
                                required>
                            <option value="">-- Pilih Kegiatan --</option>
                            @foreach($activities as $activity)
                                <option value="{{ $activity->id }}" {{ old('activity_id') == $activity->id ? 'selected' : '' }}>
                                    {{ $activity->title }} ({{ $activity->date->format('d/m/Y') }})
                                </option>
                            @endforeach
                        </select>
                        @error('activity_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Tidak ada kegiatan? <a href="{{ route('admin.activities.create') }}">Tambah kegiatan dulu</a></small>
                    </div>

                    <div class="mb-3">
                        <label for="date" class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" 
                               class="form-control @error('date') is-invalid @enderror" 
                               id="date" 
                               name="date" 
                               value="{{ old('date', date('Y-m-d')) }}"
                               required>
                        @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Keterangan <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('description') is-invalid @enderror" 
                               id="description" 
                               name="description" 
                               value="{{ old('description') }}"
                               placeholder="Contoh: Sewa Sound System"
                               required>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label">Nominal <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" 
                                   class="form-control @error('amount') is-invalid @enderror" 
                                   id="amount" 
                                   name="amount" 
                                   value="{{ old('amount') }}"
                                   placeholder="0"
                                   min="0"
                                   step="1"
                                   required>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="receipt_photo" class="form-label">Foto Bukti Pembayaran</label>
                        <input type="file" 
                               class="form-control @error('receipt_photo') is-invalid @enderror" 
                               id="receipt_photo" 
                               name="receipt_photo"
                               accept="image/*">
                        <small class="text-muted">Format: JPG, PNG. Max: 2MB. Upload foto struk/nota pembayaran.</small>
                        @error('receipt_photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-danger">Simpan Pengeluaran</button>
                        <a href="{{ route('admin.expenses.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection