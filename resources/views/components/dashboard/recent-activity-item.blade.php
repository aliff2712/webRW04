<div class="list-group-item border-0 px-0 py-3">
    <div class="d-flex justify-content-between align-items-start">
        <div class="flex-grow-1">
            <h6 class="mb-1 fw-semibold">{{ $activity->title }}</h6>

            <small class="text-muted">
                {{ $activity->date->format('d/m/Y') }}
            </small>
            <br>
            <small class="text-danger fw-semibold">
                Rp {{ number_format($activity->expenses_sum_amount ?? 0, 0, ',', '.') }}
            </small>
        </div>

        <a href="{{ route('admin.activities.show', $activity) }}"
           class="btn btn-sm btn-outline-primary">
            Detail
        </a>
    </div>
</div>
