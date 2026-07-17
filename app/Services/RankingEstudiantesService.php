<?php

namespace App\Services;

use App\Models\Entrega;
use App\Models\Estudiante;
use Illuminate\Support\Collection;

class RankingEstudiantesService
{
    /**
     * Modelo de entregas utilizado como fuente de datos.
     */
    private Entrega $entregaModel;

    /**
     * Modelo de estudiantes utilizado para resolver nombres.
     */
    private Estudiante $estudianteModel;

    /**
     * Inicializa el servicio con los modelos requeridos.
     */
    public function __construct()
    {
        $this->entregaModel = new Entrega();
        $this->estudianteModel = new Estudiante();
    }

    /**
     * Genera el ranking final de estudiantes según el promedio de sus entregas.
     */
    public function generarRanking(): Collection
    {
        $entregas = $this->entregaModel->obtenerCollection();

        return $this->construirRanking($entregas);
    }

    /**
     * Calcula el promedio de notas por estudiante.
     *
     * @param Collection $entregas
     */
    private function calcularPromedios(Collection $entregas): Collection
    {
        return $entregas
            ->groupBy('estudiante_id')
            ->map(function (Collection $grupo, int $idEstudiante): array {
                $promedio = $grupo->reduce(function (float $acumulador, array $entrega): float {
                    return $acumulador + (float) $entrega['nota'];
                }, 0) / $grupo->count();

                return [
                    'estudiante_id'     => $idEstudiante,
                    'nombre'            => $this->estudianteModel->obtenerNombre($idEstudiante),
                    'promedio'          => round($promedio, 2),
                    'cantidad_entregas' => $grupo->count(),
                ];
            })
            ->values();
    }

    /**
     * Ordena los promedios de mayor a menor.
     *
     * @param Collection $promedios
     */
    private function ordenarRanking(Collection $promedios): Collection
    {
        return $promedios
            ->sortByDesc('promedio')
            ->values();
    }

    /**
     * Construye el ranking final con posición asignada.
     *
     * @param Collection $entregas
     */
    private function construirRanking(Collection $entregas): Collection
    {
        return $this->ordenarRanking($this->calcularPromedios($entregas))
            ->filter(function ($item) {
                return $item['promedio'] >= 60;
            })
            ->take(10)
            ->values()
            ->map(function (array $item, int $indice): array {
                return [
                    'posicion'          => $indice + 1,
                    'estudiante_id'     => $item['estudiante_id'],
                    'nombre'            => $item['nombre'],
                    'promedio'          => $item['promedio'],
                    'cantidad_entregas' => $item['cantidad_entregas'],
                ];
            });
    }
}
