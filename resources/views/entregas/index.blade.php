@extends('layouts.app')

@section('title', 'Filtro de Entregas | Aula Virtual')

@section('contenido')
    <section class="section-panel">
        <div class="section-panel__header">
            <h2>Filtro de Entregas</h2>
            <p class="section-panel__description">
                Consulta entregas por estudiante, tarea y estado para preparar la próxima fase del sistema.
            </p>
        </div>

        <div class="grid-layout">
            <div class="filter-card">
                <form action="{{ route('entregas.index') }}" method="GET" class="filter-form">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="estudiante">Estudiante</label>
                            <select name="estudiante" id="estudiante">
                                <option value="">Todos los estudiantes</option>
                                @foreach ($estudiantes as $estudiante)
                                    <option value="{{ $estudiante['id'] }}" {{ ($criterios['estudiante'] ?? '') == $estudiante['id'] ? 'selected' : '' }}>
                                        {{ $estudiante['nombre'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="tarea">Tarea</label>
                            <select name="tarea" id="tarea">
                                <option value="">Todas las tareas</option>
                                @foreach ($tareas as $tarea)
                                    <option value="{{ $tarea['id'] }}" {{ ($criterios['tarea'] ?? '') == $tarea['id'] ? 'selected' : '' }}>
                                        {{ $tarea['titulo'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="estado">Estado</label>
                            <select name="estado" id="estado">
                                <option value="">Todos</option>
                                <option value="Entregado" {{ ($criterios['estado'] ?? '') === 'Entregado' ? 'selected' : '' }}>Entregado</option>
                                <option value="Pendiente" {{ ($criterios['estado'] ?? '') === 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                                <option value="Atrasado" {{ ($criterios['estado'] ?? '') === 'Atrasado' ? 'selected' : '' }}>Atrasado</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Buscar</button>
                        <a href="{{ route('entregas.index') }}" class="btn btn-secondary">Limpiar filtros</a>
                    </div>
                </form>
            </div>

            <div class="results-card">
                <div class="results-card__header">
                    <h3>Resultados</h3>
                    <span class="results-count">{{ $entregas->count() }} resultados encontrados</span>
                </div>

                @if ($entregas->isNotEmpty())
                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Estudiante</th>
                                    <th>Tarea</th>
                                    <th>Nota</th>
                                    <th>Estado</th>
                                    <th>Fecha de entrega</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($entregas as $entrega)
                                    @php
                                        $estudiante = collect($estudiantes)->firstWhere('id', $entrega['estudiante_id']);
                                        $tarea = collect($tareas)->firstWhere('id', $entrega['tarea_id']);
                                    @endphp
                                    <tr>
                                        <td>{{ $entrega['id'] }}</td>
                                        <td>{{ $estudiante['nombre'] ?? 'No disponible' }}</td>
                                        <td>{{ $tarea['titulo'] ?? 'No disponible' }}</td>
                                        <td>{{ $entrega['nota'] }}</td>
                                        <td>
                                            <span class="status-badge status-{{ strtolower($entrega['estado']) }}">
                                                {{ $entrega['estado'] }}
                                            </span>
                                        </td>
                                        <td>{{ $entrega['fecha_entrega'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="empty-table">No se encontraron entregas con los criterios seleccionados.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state compact">
                        <div class="empty-state__icon">🔎</div>
                        <h3>No se encontraron entregas con los criterios seleccionados.</h3>
                        <a href="{{ route('entregas.index') }}" class="btn btn-primary">Limpiar filtros</a>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
