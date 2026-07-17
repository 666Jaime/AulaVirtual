<?php

namespace App\Services;

use App\Models\Entrega;
use Illuminate\Support\Collection;

class EntregaFilterService
{
    /**
     * Modelo de entregas utilizado como fuente única de datos.
     */
    private Entrega $entregaModel;

    /**
     * Modelo de estudiantes para resolver IDs por nombre.
     */
    private \App\Models\Estudiante $estudianteModel;

    /**
     * Inicializa el servicio con los modelos necesarios.
     */
    public function __construct()
    {
        $this->entregaModel = new Entrega();
        $this->estudianteModel = new \App\Models\Estudiante();
    }

    /**
     * Filtra las entregas usando criterios opcionales.
     *
     * @param array<string, mixed> $criterios
     */
    public function filtrarEntregas(array $criterios): Collection
    {
        $coleccion = $this->entregaModel->obtenerCollection();

        return $this->aplicarFiltros($coleccion, $criterios);
    }

    /**
     * Aplica los filtros de forma secuencial sobre la colección base.
     *
     * @param Collection $coleccion
     * @param array<string, mixed> $criterios
     */
    private function aplicarFiltros(Collection $coleccion, array $criterios): Collection
    {
        return $coleccion
            ->when(! empty($criterios['estudiante']), function (Collection $items) use ($criterios): Collection {
                return $this->filtrarPorEstudiante($items, (string) $criterios['estudiante']);
            })
            ->when(! empty($criterios['tarea']), function (Collection $items) use ($criterios): Collection {
                return $this->filtrarPorTarea($items, (int) $criterios['tarea']);
            })
            ->when(! empty($criterios['estado']), function (Collection $items) use ($criterios): Collection {
                return $this->filtrarPorEstado($items, (string) $criterios['estado']);
            });
    }

    /**
     * Filtra la colección por nombre de estudiante (búsqueda parcial).
     */
    private function filtrarPorEstudiante(Collection $coleccion, string $nombreEstudiante): Collection
    {
        $estudiantesIds = $this->estudianteModel->obtenerEstudiantes()
            ->filter(function ($estudiante) use ($nombreEstudiante) {
                return stripos($estudiante['nombre'], $nombreEstudiante) !== false;
            })
            ->pluck('id')
            ->toArray();

        return $coleccion
            ->whereIn('estudiante_id', $estudiantesIds)
            ->values();
    }

    /**
     * Filtra la colección por tarea.
     */
    private function filtrarPorTarea(Collection $coleccion, int $idTarea): Collection
    {
        return $coleccion
            ->where('tarea_id', $idTarea)
            ->values();
    }

    /**
     * Filtra la colección por estado.
     */
    private function filtrarPorEstado(Collection $coleccion, string $estado): Collection
    {
        return $coleccion
            ->where('estado', $estado)
            ->values();
    }
}
