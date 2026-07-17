@extends('layouts.app')

@section('title', 'Ranking | Aula Virtual')

@section('contenido')
    <section class="section-panel">
        <div class="section-panel__header">
            <h2>Ranking</h2>
        </div>

        <div class="empty-state">
            <div class="empty-state__icon">🛠️</div>
            <h3>Módulo en construcción</h3>
            <p>Esta sección estará disponible en fases posteriores.</p>
            <a href="{{ route('inicio') }}" class="btn btn-primary">Volver al Inicio</a>
        </div>
    </section>
@endsection
