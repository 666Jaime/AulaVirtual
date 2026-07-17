@props(['estado'])

@php
    $estadoLower = strtolower(trim($estado));
    $badgeClass = '';
    
    if (in_array($estadoLower, ['entregado', 'pendiente', 'atrasado'])) {
        $badgeClass = 'status-badge status-' . $estadoLower;
    } elseif ($estadoLower === 'top 3' || $estadoLower === 'top-3') {
        $badgeClass = 'badge-premio';
    } else {
        $badgeClass = 'badge-normal';
    }
@endphp

<span {{ $attributes->merge(['class' => $badgeClass]) }}>
    {{ $estado }}
</span>
