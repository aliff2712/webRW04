<div class="p-4 bg-{{ $color }} bg-opacity-10 rounded-3">
    <p class="text-muted text-uppercase small mb-2 fw-semibold">
        {{ $label }}
    </p>
    <h3 class="text-{{ $color }} fw-bold mb-0">
        Rp {{ number_format($amount,0,',','.') }}
    </h3>
</div>
