@props(['estado'])

@php
    $estadoLower = strtolower(trim($estado));
    $badgeClass  = '';

    $mapa = [
        'entregado'  => 'status-badge status-entregado',
        'pendiente'  => 'status-badge status-pendiente',
        'atrasado'   => 'status-badge status-atrasado',
        'top 1'      => 'badge-top badge-top-1',
        'top 2'      => 'badge-top badge-top-2',
        'top 3'      => 'badge-top badge-top-3',
        'excelente'  => 'badge-excelente',
        'bueno'      => 'badge-bueno',
    ];

    $badgeClass = $mapa[$estadoLower] ?? 'badge-normal';
@endphp

<span {{ $attributes->merge(['class' => $badgeClass]) }}>
    {{ $estado }}
</span>
