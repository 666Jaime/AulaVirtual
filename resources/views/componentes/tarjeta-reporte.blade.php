@props(['titulo'])

<div class="report-card">
    <div class="report-card__header">
        <h3>{{ $titulo }}</h3>
    </div>

    <div class="report-card__body">
        {{ $slot }}
    </div>
</div>
