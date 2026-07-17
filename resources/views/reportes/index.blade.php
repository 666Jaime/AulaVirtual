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
            @component('componentes.tarjeta-reporte', ['titulo' => 'Promedio por Estudiante'])
                @if (! empty($promedioEstudiantes))
                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Estudiante</th>
                                    <th>Promedio</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($promedioEstudiantes as $item)
                                    <tr>
                                        <td>{{ $item['id'] }}</td>
                                        <td>{{ $item['nombre'] }}</td>
                                        <td>{{ $item['promedio'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="report-empty">No hay datos disponibles.</p>
                @endif
            @endcomponent

            @component('componentes.tarjeta-reporte', ['titulo' => 'Promedio por Tarea'])
                @if (! empty($promedioTareas))
                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Tarea</th>
                                    <th>Promedio</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($promedioTareas as $item)
                                    <tr>
                                        <td>{{ $item['id'] }}</td>
                                        <td>{{ $item['titulo'] }}</td>
                                        <td>{{ $item['promedio'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="report-empty">No hay datos disponibles.</p>
                @endif
            @endcomponent

            @component('componentes.tarjeta-reporte', ['titulo' => 'Porcentaje de Entregas Atrasadas'])
                <div class="report-kpi">
                    <div class="kpi-value {{ $colorClase }}">{{ $porcentajeAtrasadas }}%</div>
                </div>
            @endcomponent
        </div>
    </section>
@endsection
