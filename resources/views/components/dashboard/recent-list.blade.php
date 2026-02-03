<div class="card border-0 shadow-sm h-100">
    <div class="card-header bg-white border-0 py-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-semibold">{{ $title }}</h5>
            @isset($action)
                <a href="{{ $action }}" class="btn btn-sm btn-outline-{{ $color }}">
                    Lihat Semua
                </a>
            @endisset
        </div>
    </div>

    <div class="card-body">
        @if($items->count() > 0)
            <div class="list-group list-group-flush">
                {{ $slot }}
            </div>
        @else
            <x-dashboard.empty-state :message="$emptyMessage" />
        @endif
    </div>
</div>
