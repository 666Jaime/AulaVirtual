@extends('layouts.app')

@section('title', 'Inicio | Aula Virtual')

@section('contenido')
    <section class="hero">
        <div class="hero__content">
            <span class="hero__eyebrow">✨ Panel principal</span>
            <h1>Bienvenido al Aula Virtual</h1>
            <p>
                Tu espacio académico para consultar entregas, visualizar reportes de rendimiento
                y seguir el ranking de tus estudiantes.
            </p>
        </div>
    </section>

    <section class="cards-grid">
        <a href="{{ route('entregas.index') }}" style="text-decoration: none; color: inherit; display: block;">
            <x-card title="Filtro de Entregas" icon="📦" description="Busca y filtra entregas por estudiante, tarea o estado." class="feature-card">
                <p>Consulta y organiza el flujo de entregas con criterios combinados.</p>
            </x-card>
        </a>

        <a href="{{ route('reportes.index') }}" style="text-decoration: none; color: inherit; display: block;">
            <x-card title="Reportes Académicos" icon="📊" description="Estadísticas de promedios y rendimiento general." class="feature-card">
                <p>Visualiza promedios por estudiante, por tarea y el porcentaje de atrasos.</p>
            </x-card>
        </a>

        <a href="{{ route('ranking') }}" style="text-decoration: none; color: inherit; display: block;">
            <x-card title="Ranking de Estudiantes" icon="🏆" description="Clasificación basada en el promedio de notas." class="feature-card">
                <p>Identifica a los estudiantes más destacados del período académico.</p>
            </x-card>
        </a>
    </section>
@endsection
