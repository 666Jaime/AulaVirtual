@extends('layouts.app')

@section('title', 'Ranking | Aula Virtual')

@section('contenido')
    <section class="section-panel">
        <div class="section-panel__header">
            <h2>Ranking de Estudiantes</h2>
            <p class="section-panel__description">
                Clasificación basada en el promedio de notas de cada estudiante según las entregas simuladas.
            </p>
        </div>

        @php
            $ranking = $ranking ?? collect();
            $mejorPromedio = $ranking->first()['promedio'] ?? 0;
            $cantParticipantes = $ranking->count();
        @endphp

        <div class="report-grid report-grid--tables">
            @component('componentes.tarjeta-reporte', ['titulo' => 'Clasificación general'])
                @if ($ranking->isNotEmpty())
                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Posición</th>
                                    <th>Estudiante</th>
                                    <th>Promedio</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($ranking as $item)
                                    <tr>
                                        <td>#{{ $item['posicion'] }}</td>
                                        <td>{{ $item['nombre'] }}</td>
                                        <td>{{ $item['promedio'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="report-empty">No hay datos disponibles para generar el ranking.</p>
                @endif
            @endcomponent

            @component('componentes.tarjeta-reporte', ['titulo' => 'Resumen'])
                <div class="report-kpi">
                    <div class="kpi-value kpi-success">{{ $cantParticipantes }}</div>
                    <p class="report-empty">Participantes en el ranking.</p>
                </div>
            @endcomponent

            @component('componentes.tarjeta-reporte', ['titulo' => 'Mejor promedio'])
                <div class="report-kpi">
                    <div class="kpi-value kpi-warning">{{ $mejorPromedio }}</div>
                    <p class="report-empty">Máximo rendimiento registrado.</p>
                </div>
            @endcomponent
        </div>
    </section>
@endsection
