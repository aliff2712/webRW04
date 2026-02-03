<div class="list-group-item border-0 px-0 py-3">
    <div class="d-flex justify-content-between align-items-start">
        <div class="flex-grow-1">
            <h6 class="mb-1 fw-semibold">{{ $income->source }}</h6>
            <small class="text-muted">
                {{ $income->date->format('d/m/Y') }}
            </small>
        </div>

        <span class="badge bg-success bg-opacity-10 text-success fs-6 fw-semibold">
            Rp {{ number_format($income->amount, 0, ',', '.') }}
        </span>
    </div>
</div>
