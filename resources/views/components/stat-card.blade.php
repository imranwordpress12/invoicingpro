@props(['label', 'value', 'icon' => 'bi-graph-up', 'color' => 'primary'])

<div class="col-md-3 col-sm-6 mb-3">
    <div class="card border-0 shadow-sm h-100">
        <div class="card-body d-flex align-items-center">
            <div class="rounded-circle bg-{{ $color }} bg-opacity-10 p-3 me-3">
                <i class="bi {{ $icon }} text-{{ $color }} fs-4"></i>
            </div>
            <div>
                <div class="text-muted small">{{ $label }}</div>
                <div class="fs-4 fw-bold">{{ $value }}</div>
            </div>
        </div>
    </div>
</div>
