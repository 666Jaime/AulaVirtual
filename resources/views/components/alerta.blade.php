@props(['tipo' => 'info', 'mensaje' => null])

@php
    $tipo = strtolower($tipo);
    $clasesValidas = [
        'success' => 'flash-success',
        'error' => 'flash-error',
        'warning' => 'flash-warning',
        'info' => 'flash-info',
    ];
    $clase = $clasesValidas[$tipo] ?? 'flash-info';
    
    $iconos = [
        'success' => '✔',
        'error' => '❌',
        'warning' => '⚠️',
        'info' => 'ℹ️',
    ];
    $icono = $iconos[$tipo] ?? 'ℹ️';
@endphp

<div {{ $attributes->merge(['class' => 'flash-message ' . $clase]) }} role="alert">
    <strong>{{ $icono }}</strong> {{ $mensaje ?? $slot }}
</div>
