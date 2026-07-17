@extends('layouts.app')

@section('contenido')

<div class="container">

    <div class="header-seccion">
        <h1>🏆 Ranking de Estudiantes</h1>
        <p>
            Clasificación académica según el promedio obtenido
            en todas las entregas realizadas.
        </p>
    </div>


    @if(session('success'))
        <x-alerta tipo="success" :mensaje="session('success')" />
    @endif


    @if(session('error'))
        <x-alerta tipo="error" :mensaje="session('error')" />
    @endif


    @if(isset($ranking) && count($ranking) > 0)

        @php
            $mejorEstudiante = $ranking->first();
        @endphp


        <div class="dashboard-resumen">

            <x-card title="Total estudiantes" class="card-estadistica">
                <span>
                    {{ count($ranking) }}
                </span>
            </x-card>


            <x-card title="Mejor promedio" class="card-estadistica">
                <span>
                    {{ number_format($mejorEstudiante['promedio'],2) }}
                </span>
            </x-card>


            <x-card title="Primer lugar" class="card-estadistica">
                <span>
                    {{ $mejorEstudiante['nombre'] }}
                </span>
            </x-card>

        </div>


        <div class="tabla-contenedor">

            <x-tabla :encabezados="['Posición', 'Estudiante', 'Promedio', 'Entregas', 'Reconocimiento']" class="tabla-moderna">
                @foreach($ranking as $estudiante)
                    <tr>
                        <td>
                            @if($estudiante['posicion'] == 1)
                                🥇
                            @elseif($estudiante['posicion'] == 2)
                                🥈
                            @elseif($estudiante['posicion'] == 3)
                                🥉
                            @else
                                {{ $estudiante['posicion'] }}
                            @endif
                        </td>

                        <td>
                            {{ $estudiante['nombre'] }}
                        </td>

                        <td>
                            <strong>
                                {{ number_format($estudiante['promedio'],2) }}
                            </strong>
                        </td>

                        <td>
                            {{ $estudiante['cantidad_entregas'] ?? 'N/A' }}
                        </td>

                        <td>
                            @if($estudiante['posicion'] <= 3)
                                <x-badge-estado estado="Top 3" />
                            @else
                                <x-badge-estado estado="Participante" />
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-tabla>

        </div>


    @else

        <div class="sin-datos">
            <h3>
                No existe información del ranking.
            </h3>
            <p>
                Verifica que existan entregas registradas.
            </p>
        </div>

    @endif


</div>

@endsection