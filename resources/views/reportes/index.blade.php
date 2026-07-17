@extends('layouts.app')

@section('title', 'Reporte Académico | Aula Virtual')

@section('contenido')
    <section class="section-panel">
        <div class="section-panel__header">
            <h2>📊 Reporte Académico — Ingeniería de Sistemas</h2>
            <p class="section-panel__description">
                Rendimiento de los 15 estudiantes en las 4 tareas del período. Promedios calculados sobre 100 puntos.
            </p>
        </div>

        @php
            $promedioEstudiantes = $reporte['promedio_estudiantes'] ?? [];
            $promedioTareas      = $reporte['promedio_tareas']      ?? [];
            $porcentajeAtrasadas = $reporte['porcentaje_atrasadas'] ?? 0;

            // Color del KPI de atrasadas
            if ($porcentajeAtrasadas < 20)      { $colorClase = 'kpi-success'; }
            elseif ($porcentajeAtrasadas <= 40)  { $colorClase = 'kpi-warning'; }
            else                                 { $colorClase = 'kpi-danger'; }

            // Títulos de las 4 tareas (para encabezados)
            $titulosTareas = [
                1 => 'Ensayo Laravel',
                2 => 'Cuestionario PHP',
                3 => 'Proyecto HTML/CSS',
                4 => 'Mapa MVC',
            ];
        @endphp

        {{-- ══════════════ NOTAS POR ALUMNO ══════════════ --}}
        <div class="report-section">
            <h3 class="report-section__title">📋 Notas por Alumno (4 tareas)</h3>
            @if (!empty($promedioEstudiantes))
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Estudiante</th>
                                @foreach ($titulosTareas as $tid => $titulo)
                                    <th class="th-nota">📝 {{ $titulo }}</th>
                                @endforeach
                                <th class="th-promedio">⭐ Promedio</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($promedioEstudiantes as $item)
                                @php
                                    $prom      = (float) $item['promedio'];
                                    $promClase = $prom >= 70 ? 'promedio-aprobado' : ($prom >= 50 ? 'promedio-regular' : 'promedio-reprobado');
                                @endphp
                                <tr>
                                    <td class="td-id">{{ $item['id'] }}</td>
                                    <td class="td-nombre">{{ $item['nombre'] }}</td>
                                    @foreach ([1, 2, 3, 4] as $tid)
                                        @php
                                            $dato  = $item["tarea_{$tid}"] ?? ['nota' => null, 'estado' => '—'];
                                            $nota  = $dato['nota'];
                                            $est   = $dato['estado'];
                                            $nc    = ($nota !== null && $nota > 0)
                                                     ? ($nota >= 70 ? 'nota-aprobado' : ($nota >= 50 ? 'nota-regular' : 'nota-reprobado'))
                                                     : '';
                                        @endphp
                                        <td class="td-nota">
                                            @if ($est === 'No presento')
                                                <span class="status-badge status-nopresento" style="font-size:0.72rem;">No presentó</span>
                                            @elseif ($nota !== null)
                                                <span class="nota-pill {{ $nc }}">{{ $nota }}<small>/100</small></span>
                                            @else
                                                <span class="no-nota">—</span>
                                            @endif
                                        </td>
                                    @endforeach
                                    <td class="td-promedio">
                                        <span class="promedio-pill {{ $promClase }}">
                                            {{ number_format($prom, 1) }}<small>/100</small>
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="report-empty">No hay datos disponibles.</p>
            @endif
        </div>

        {{-- ══════════════ GRILLA: PROMEDIO TAREAS + ATRASADAS ══════════════ --}}
        <div class="report-grid" style="margin-top: 28px;">

            <x-card title="📝 Promedio por Tarea">
                @if (!empty($promedioTareas))
                    <x-tabla :encabezados="['Tarea', 'Promedio del grupo']">
                        @foreach ($promedioTareas as $item)
                            @php
                                $prom = (int) $item['promedio'];
                                $nc   = $prom >= 70 ? 'nota-aprobado' : ($prom >= 50 ? 'nota-regular' : 'nota-reprobado');
                            @endphp
                            <tr>
                                <td class="td-tarea">{{ $item['titulo'] }}</td>
                                <td class="td-nota">
                                    <span class="nota-pill {{ $nc }}">
                                        {{ number_format($item['promedio'], 1) }}<small>/100</small>
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </x-tabla>
                @else
                    <p class="report-empty">No hay datos disponibles.</p>
                @endif
            </x-card>

            <x-card title="⏰ Entregas Atrasadas">
                <div class="report-kpi">
                    <div class="kpi-value {{ $colorClase }}">{{ $porcentajeAtrasadas }}%</div>
                    <div class="kpi-label">del total de entregas</div>
                </div>
            </x-card>

        </div>
    </section>
@endsection
