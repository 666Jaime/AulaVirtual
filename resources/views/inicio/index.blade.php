@extends('layouts.app')

@section('title', 'Inicio | Aula Virtual')

@section('contenido')
    <section class="hero">
        <div class="hero__content">
            <span class="hero__eyebrow">Panel principal</span>
            <h1>Bienvenido a tu aula virtual</h1>
            <p>
                Un espacio moderno para organizar entregas, consultar reportes académicos y visualizar el rendimiento
                del alumnado con una experiencia tipo dashboard.
            </p>
            <div class="hero__actions">
                <a href="{{ route('entregas.index') }}" class="btn btn-primary">Ver entregas</a>
                <a href="{{ route('reportes.index') }}" class="btn btn-secondary">Reportes</a>
            </div>
        </div>
    </section>

    <section class="cards-grid">
        <a href="{{ route('entregas.index') }}" class="feature-card">
            <div class="feature-card__icon">📦</div>
            <h3>Filtro de Entregas</h3>
            <p>Consulta y organiza el flujo de entregas en una vista preparada para el futuro.</p>
        </a>

        <a href="{{ route('reportes.index') }}" class="feature-card">
            <div class="feature-card__icon">📊</div>
            <h3>Reportes Académicos</h3>
            <p>Prepárate para visualizar indicadores, métricas y resúmenes del rendimiento.</p>
        </a>

        <a href="{{ route('ranking.index') }}" class="feature-card">
            <div class="feature-card__icon">🏆</div>
            <h3>Ranking de Estudiantes</h3>
            <p>Establece la base de una experiencia de comparación y motivación académica.</p>
        </a>
    </section>
@endsection
