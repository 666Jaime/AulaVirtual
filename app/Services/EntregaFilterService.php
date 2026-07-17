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
     * Inicializa el servicio con el modelo de entregas.
     */
    public function __construct()
    {
        $this->entregaModel = new Entrega();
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
                return $this->filtrarPorEstudiante($items, (int) $criterios['estudiante']);
            })
            ->when(! empty($criterios['tarea']), function (Collection $items) use ($criterios): Collection {
                return $this->filtrarPorTarea($items, (int) $criterios['tarea']);
            })
            ->when(! empty($criterios['estado']), function (Collection $items) use ($criterios): Collection {
                return $this->filtrarPorEstado($items, (string) $criterios['estado']);
            });
    }

    /**
     * Filtra la colección por estudiante.
     */
    private function filtrarPorEstudiante(Collection $coleccion, int $idEstudiante): Collection
    {
        return $coleccion
            ->where('estudiante_id', $idEstudiante)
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
