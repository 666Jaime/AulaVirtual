@extends('layouts.app')

@section('title', 'Reporte Académico | Aula Virtual')

@section('contenido')
    <section class="section-panel">
        <div class="section-panel__header">
            <h2>Reporte Académico</h2>
            <p class="section-panel__description">
                Resumen visual del rendimiento académico basado en las entregas simuladas del sistema.
            </p>
        </div>

        @php
            $promedioEstudiantes = $reporte['promedio_estudiantes'] ?? [];
            $promedioTareas = $reporte['promedio_tareas'] ?? [];
            $porcentajeAtrasadas = $reporte['porcentaje_atrasadas'] ?? 0;
            $colorClase = 'kpi-danger';

            if ($porcentajeAtrasadas < 20) {
                $colorClase = 'kpi-success';
            } elseif ($porcentajeAtrasadas >= 20 && $porcentajeAtrasadas <= 40) {
                $colorClase = 'kpi-warning';
            }
        @endphp

        <div class="report-grid report-grid--tables">
            <x-card title="Promedio por Estudiante">
                @if (! empty($promedioEstudiantes))
                    <x-tabla :encabezados="['#', 'Estudiante', 'Promedio']">
                        @foreach ($promedioEstudiantes as $item)
                            <tr>
                                <td>{{ $item['id'] }}</td>
                                <td>{{ $item['nombre'] }}</td>
                                <td>{{ $item['promedio'] }}</td>
                            </tr>
                        @endforeach
                    </x-tabla>
                @else
                    <p class="report-empty">No hay datos disponibles.</p>
                @endif
            </x-card>

            <x-card title="Promedio por Tarea">
                @if (! empty($promedioTareas))
                    <x-tabla :encabezados="['#', 'Tarea', 'Promedio']">
                        @foreach ($promedioTareas as $item)
                            <tr>
                                <td>{{ $item['id'] }}</td>
                                <td>{{ $item['titulo'] }}</td>
                                <td>{{ $item['promedio'] }}</td>
                            </tr>
                        @endforeach
                    </x-tabla>
                @else
                    <p class="report-empty">No hay datos disponibles.</p>
                @endif
            </x-card>

            <x-card title="Porcentaje de Entregas Atrasadas">
                <div class="report-kpi">
                    <div class="kpi-value {{ $colorClase }}">{{ $porcentajeAtrasadas }}%</div>
                </div>
            </x-card>
        </div>
    </section>
@endsection
