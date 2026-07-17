@extends('layouts.app')

@section('title', 'Gestión de Entregas | Aula Virtual')

@section('contenido')
<section class="section-panel entregas-panel">

    {{-- ===== CABECERA ===== --}}
    <div class="section-panel__header">
        <div class="entregas-header">
            <div>
                <h2>📋 FILTRAR POR:</h2>
                <p class="section-panel__description">
                    Busca entregas por nombre o apellido del alumno, tarea o estado de entrega.
                </p>
            </div>
            <div class="entregas-stats">
                <span class="stat-pill stat-total">📦 Total: {{ $entregas->count() }}</span>
                <span class="stat-pill stat-entregado">✔ Presentó: {{ $entregas->where('estado','Presento')->count() }}</span>
                <span class="stat-pill stat-atrasado">⏰ Atrasado: {{ $entregas->where('estado','Atrasado')->count() }}</span>
                <span class="stat-pill stat-nopresento">❌ No presentó: {{ $entregas->where('estado','No presento')->count() }}</span>
            </div>
        </div>
    </div>

    {{-- ===== ALERTAS auto-dismiss--}}
    @if (session('success'))
        <div class="flash-message flash-success flash-dismissible" id="flash-msg" role="alert">
            ✔ {{ session('success') }}
            <button class="flash-close" onclick="this.parentElement.remove()" aria-label="Cerrar">✕</button>
        </div>
    @endif
    @if (session('warning'))
        <div class="flash-message flash-warning flash-dismissible" id="flash-msg" role="alert">
            ⚠️ {{ session('warning') }}
            <button class="flash-close" onclick="this.parentElement.remove()" aria-label="Cerrar">✕</button>
        </div>
    @endif

    {{-- ===== FILTROS ===== --}}
    <form action="{{ route('entregas.index') }}" method="GET" class="filtros-barra" id="filtroForm">
        <div class="filtros-grid">

            {{-- ALUMNO — datalist (select + búsqueda por nombre/apellido) --}}
            <div class="filtro-grupo">
                <label for="estudiante" class="filtro-label">
                    <span class="filtro-icono">👨‍🎓</span> Alumno
                </label>
                <div class="datalist-wrapper">
                    <input type="text"
                           name="estudiante"
                           id="estudiante"
                           class="filtro-select"
                           placeholder="— Todos los alumnos —"
                           value="{{ $criterios['estudiante'] ?? '' }}"
                           list="lista-estudiantes"
                           autocomplete="off">
                    <datalist id="lista-estudiantes">
                        @foreach ($estudiantes as $est)
                            <option value="{{ $est['nombre'] }}">{{ $est['nombre'] }}</option>
                        @endforeach
                    </datalist>
                </div>
            </div>

            {{-- TAREA — select --}}
            <div class="filtro-grupo">
                <label for="tarea" class="filtro-label">
                    <span class="filtro-icono">📝</span> Tarea
                </label>
                <select name="tarea" id="tarea" class="filtro-select">
                    <option value="">— Todas las tareas —</option>
                    @foreach ($tareas as $tarea)
                        <option value="{{ $tarea['id'] }}"
                            {{ ($criterios['tarea'] ?? '') == $tarea['id'] ? 'selected' : '' }}>
                            {{ $tarea['titulo'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- ESTADO — select --}}
            <div class="filtro-grupo">
                <label for="estado" class="filtro-label">
                    <span class="filtro-icono">🔖</span> Estado
                </label>
                <select name="estado" id="estado" class="filtro-select">
                    <option value="">— Todos los estados —</option>
                    <option value="Presento"    {{ ($criterios['estado'] ?? '') === 'Presento'    ? 'selected' : '' }}>✔ Presentó</option>
                    <option value="No presento" {{ ($criterios['estado'] ?? '') === 'No presento' ? 'selected' : '' }}>❌ No presentó</option>
                    <option value="Atrasado"    {{ ($criterios['estado'] ?? '') === 'Atrasado'    ? 'selected' : '' }}>⏰ Atrasado</option>
                </select>
            </div>

            {{-- ACCIONES --}}
            <div class="filtro-grupo filtro-limpiar">
                <label class="filtro-label">&nbsp;</label>
                <div style="display: flex; gap: 8px; align-items: stretch;">
                    <button type="submit" class="btn btn-primary">🔍 FILTRAR</button>
                    <a href="{{ route('entregas.index') }}" class="btn btn-outline-clear">🔄 Limpiar</a>
                </div>
            </div>
        </div>
    </form>

    {{-- ===== RESULTADOS DINÁMICOS ===== --}}
    <div class="entregas-resultados">
        @if ($entregas->isNotEmpty())
            @php
                $hasEstudiante = !empty($criterios['estudiante']);
                $hasTarea      = !empty($criterios['tarea']);
                $hasEstado     = !empty($criterios['estado']);

                // Modo acordeón: sin alumno específico y sin tarea específica
                $modoAcordeon  = !$hasEstudiante && !$hasTarea;
            @endphp

            @if ($hasTarea)
                {{-- ──────────────── VISTA TAREA: todos los alumnos en esa tarea ──────────────── --}}
                @php
                    $tareaActual = collect($tareas)->firstWhere('id', (int) $criterios['tarea']);
                @endphp
                <div class="resultado-titulo">
                    📝 <strong>{{ $tareaActual['titulo'] ?? 'Tarea' }}</strong>
                    @if ($hasEstado)
                        — Estado: <strong>{{ $criterios['estado'] }}</strong>
                    @endif
                    <span class="results-count" style="margin-left: 8px;">{{ $entregas->count() }} alumno(s)</span>
                </div>
                <x-tabla :encabezados="['Alumno', 'Estado', 'Nota /100', 'Fecha']">
                    @foreach ($entregas->sortBy(fn($e) => collect($estudiantes)->firstWhere('id', $e['estudiante_id'])['nombre'] ?? '') as $entrega)
                        @php
                            $est  = collect($estudiantes)->firstWhere('id', $entrega['estudiante_id']);
                            $nota = (int) $entrega['nota'];
                            $nc   = $nota >= 70 ? 'nota-aprobado' : ($nota >= 50 ? 'nota-regular' : 'nota-reprobado');
                        @endphp
                        <tr>
                            <td class="td-nombre">{{ $est['nombre'] ?? '—' }}</td>
                            <td>
                                @if ($entrega['estado'] === 'Presento')
                                    <span class="status-badge status-entregado">Presentó</span>
                                @elseif ($entrega['estado'] === 'No presento')
                                    <span class="status-badge status-nopresento">No presentó</span>
                                @else
                                    <span class="status-badge status-atrasado">Atrasado</span>
                                @endif
                            </td>
                            <td class="td-nota">
                                @if ($entrega['estado'] !== 'No presento')
                                    <span class="nota-pill {{ $nc }}">{{ $nota }}<small>/100</small></span>
                                @else
                                    <span class="no-nota">—</span>
                                @endif
                            </td>
                            <td class="td-fecha">{{ $entrega['fecha_entrega'] }}</td>
                        </tr>
                    @endforeach
                </x-tabla>

            @elseif ($hasEstudiante)
                {{-- ──────────────── VISTA ALUMNO: sus 4 tareas ──────────────── --}}
                @php
                    $estNombre = collect($estudiantes)->first(fn($e) =>
                        stripos($e['nombre'], $criterios['estudiante']) !== false
                    )['nombre'] ?? $criterios['estudiante'];
                @endphp
                <div class="resultado-titulo">
                    👨‍🎓 <strong>{{ $estNombre }}</strong>
                    <span class="results-count" style="margin-left: 8px;">{{ $entregas->count() }} tarea(s)</span>
                </div>
                <x-tabla :encabezados="['Tarea', 'Estado', 'Nota /100', 'Fecha']">
                    @foreach ($entregas->sortBy('tarea_id') as $entrega)
                        @php
                            $tar  = collect($tareas)->firstWhere('id', $entrega['tarea_id']);
                            $nota = (int) $entrega['nota'];
                            $nc   = $nota >= 70 ? 'nota-aprobado' : ($nota >= 50 ? 'nota-regular' : 'nota-reprobado');
                        @endphp
                        <tr>
                            <td class="td-tarea">{{ $tar['titulo'] ?? '—' }}</td>
                            <td>
                                @if ($entrega['estado'] === 'Presento')
                                    <span class="status-badge status-entregado">Presentó</span>
                                @elseif ($entrega['estado'] === 'No presento')
                                    <span class="status-badge status-nopresento">No presentó</span>
                                @else
                                    <span class="status-badge status-atrasado">Atrasado</span>
                                @endif
                            </td>
                            <td class="td-nota">
                                @if ($entrega['estado'] !== 'No presento')
                                    <span class="nota-pill {{ $nc }}">{{ $nota }}<small>/100</small></span>
                                @else
                                    <span class="no-nota">—</span>
                                @endif
                            </td>
                            <td class="td-fecha">{{ $entrega['fecha_entrega'] }}</td>
                        </tr>
                    @endforeach
                </x-tabla>

            @else
                {{-- ──────────────── VISTA ACORDEÓN: todos / solo estado ──────────────── --}}
                @php
                    $entregasPorAlumno = $entregas->groupBy('estudiante_id');
                    // Ordenar alumnos por apellido
                    $alumnosOrdenados  = $entregasPorAlumno->keys()->map(fn($id) =>
                        collect($estudiantes)->firstWhere('id', $id)
                    )->filter()->sortBy(fn($e) =>
                        iconv('UTF-8', 'ASCII//TRANSLIT', strtolower(last(explode(' ', $e['nombre']))))
                    );
                @endphp

                <div class="resultado-titulo">
                    👥 <strong>{{ $alumnosOrdenados->count() }} alumno(s)</strong>
                    @if ($hasEstado)
                        — Filtrado por estado: <strong>{{ $criterios['estado'] }}</strong>
                    @endif
                    <span style="font-size:0.84rem; color: var(--muted); margin-left:6px;">Haz clic en un alumno para ver sus tareas</span>
                </div>

                <div class="acordeon-lista">
                    @foreach ($alumnosOrdenados as $estInfo)
                        @php
                            $grupoAlumno = $entregasPorAlumno->get($estInfo['id']);
                            $presentadas = $grupoAlumno->where('estado', 'Presento')->count();
                            $atrasadas   = $grupoAlumno->where('estado', 'Atrasado')->count();
                            $noPres      = $grupoAlumno->where('estado', 'No presento')->count();
                            $promAlumno  = $grupoAlumno
                                ->filter(fn($e) => $e['estado'] !== 'No presento')
                                ->avg('nota');
                            $promAlumno  = $promAlumno ? round($promAlumno, 1) : null;
                            $promClase   = $promAlumno
                                ? ($promAlumno >= 70 ? 'nota-aprobado' : ($promAlumno >= 50 ? 'nota-regular' : 'nota-reprobado'))
                                : 'nota-reprobado';
                        @endphp
                        <details class="alumno-accordion">
                            <summary class="alumno-summary">
                                <span class="summary-nombre">{{ $estInfo['nombre'] }}</span>
                                <span class="summary-chips">
                                    @if ($presentadas) <span class="mini-chip chip-presento">✔ {{ $presentadas }}</span> @endif
                                    @if ($atrasadas)   <span class="mini-chip chip-atrasado">⏰ {{ $atrasadas }}</span> @endif
                                    @if ($noPres)      <span class="mini-chip chip-nopres">❌ {{ $noPres }}</span> @endif
                                    @if ($promAlumno !== null)
                                        <span class="nota-pill {{ $promClase }}" style="font-size: 0.78rem; padding: 3px 10px;">
                                            Prom. {{ $promAlumno }}<small>/100</small>
                                        </span>
                                    @endif
                                    <span class="accordion-arrow">▾</span>
                                </span>
                            </summary>
                            <div class="accordion-content">
                                <table class="data-table accordion-table">
                                    <thead>
                                        <tr>
                                            <th>Tarea</th>
                                            <th>Estado</th>
                                            <th>Nota /100</th>
                                            <th>Fecha</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($grupoAlumno->sortBy('tarea_id') as $entrega)
                                            @php
                                                $tar  = collect($tareas)->firstWhere('id', $entrega['tarea_id']);
                                                $nota = (int) $entrega['nota'];
                                                $nc   = $nota >= 70 ? 'nota-aprobado' : ($nota >= 50 ? 'nota-regular' : 'nota-reprobado');
                                            @endphp
                                            <tr>
                                                <td class="td-tarea">{{ $tar['titulo'] ?? '—' }}</td>
                                                <td>
                                                    @if ($entrega['estado'] === 'Presento')
                                                        <span class="status-badge status-entregado">Presentó</span>
                                                    @elseif ($entrega['estado'] === 'No presento')
                                                        <span class="status-badge status-nopresento">No presentó</span>
                                                    @else
                                                        <span class="status-badge status-atrasado">Atrasado</span>
                                                    @endif
                                                </td>
                                                <td class="td-nota">
                                                    @if ($entrega['estado'] !== 'No presento')
                                                        <span class="nota-pill {{ $nc }}">{{ $nota }}<small>/100</small></span>
                                                    @else
                                                        <span class="no-nota">—</span>
                                                    @endif
                                                </td>
                                                <td class="td-fecha">{{ $entrega['fecha_entrega'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </details>
                    @endforeach
                </div>
            @endif

        @else
            <div class="empty-state compact">
                <div class="empty-state__icon">🔎</div>
                <h3>No se encontraron entregas</h3>
                <p>Prueba ajustando los filtros de búsqueda.</p>
                <a href="{{ route('entregas.index') }}" class="btn btn-primary">Limpiar filtros</a>
            </div>
        @endif
    </div>

</section>

<script>
    // Auto-dismiss de alertas a los 4 segundos
    (function () {
        var msg = document.getElementById('flash-msg');
        if (msg) {
            setTimeout(function () {
                msg.style.transition = 'opacity 0.5s ease';
                msg.style.opacity = '0';
                setTimeout(function () { msg.remove(); }, 500);
            }, 4000);
        }
    })();
</script>
@endsection
