<div class="list-group-item border-0 px-0 py-3">
    <div class="d-flex justify-content-between align-items-start">
        <div class="flex-grow-1">
            <h6 class="mb-1 fw-semibold">{{ $expense->description }}</h6>

            <small class="text-muted">
                {{ $expense->activity->title }}
            </small>
            <br>
            <small class="text-muted">
                {{ $expense->date->format('d/m/Y') }}
            </small>
        </div>

        <span class="badge bg-danger bg-opacity-10 text-danger fs-6 fw-semibold">
            Rp {{ number_format($expense->amount, 0, ',', '.') }}
        </span>
    </div>
</div>
