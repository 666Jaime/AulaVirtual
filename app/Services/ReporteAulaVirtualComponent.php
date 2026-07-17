<?php

namespace App\Services;

use App\Models\Entrega;
use App\Models\Estudiante;
use App\Models\Tarea;
use Illuminate\Support\Collection;

class ReporteAulaVirtualComponent
{
    /**
     * Modelo de entregas utilizado como fuente única de datos.
     */
    private Entrega $entregaModel;

    /**
     * Modelo de estudiantes para resolver nombres.
     */
    private Estudiante $estudianteModel;

    /**
     * Modelo de tareas para resolver títulos.
     */
    private Tarea $tareaModel;

    /**
     * Inicializa el componente con los modelos requeridos.
     */
    public function __construct()
    {
        $this->entregaModel = new Entrega();
        $this->estudianteModel = new Estudiante();
        $this->tareaModel = new Tarea();
    }

    /**
     * Genera el reporte académico multidimensional.
     *
     * @return array{
     *     promedio_estudiantes: array<int, array{id: int, nombre: string, promedio: float}>,
     *     promedio_tareas: array<int, array{id: int, titulo: string, promedio: float}>,
     *     porcentaje_atrasadas: float
     * }
     */
    public function generarReporte(): array
    {
        $entregas = $this->entregaModel->obtenerCollection();

        return $this->construirReporte($entregas);
    }

    /**
     * Calcula el promedio de notas por estudiante.
     *
     * @param Collection $entregas
     * @return array<int, array{id: int, nombre: string, promedio: float}>
     */
    private function promedioPorEstudiante(Collection $entregas): array
    {
        // IDs de las 4 tareas que existen en el sistema
        $tareasIds = [1, 2, 3, 4];

        return $entregas
            ->groupBy('estudiante_id')
            ->map(function (Collection $grupo, int $idEstudiante) use ($tareasIds): array {
                // Sólo considera notas donde el alumno presentó o se atrasó (no "No presento")
                $notasValidas = $grupo->filter(fn($e) => $e['estado'] !== 'No presento');

                $promedio = $notasValidas->isNotEmpty()
                    ? $notasValidas->reduce(fn(float $acc, array $e): float => $acc + (float) $e['nota'], 0)
                        / $notasValidas->count()
                    : 0;

                // Construir las notas individuales por tarea
                $notas = [];
                foreach ($tareasIds as $tareaId) {
                    $entrega = $grupo->firstWhere('tarea_id', $tareaId);
                    $notas["tarea_{$tareaId}"] = $entrega
                        ? ['nota' => (int) $entrega['nota'], 'estado' => $entrega['estado']]
                        : ['nota' => null, 'estado' => '—'];
                }

                return array_merge([
                    'id'       => $idEstudiante,
                    'nombre'   => $this->estudianteModel->obtenerNombre($idEstudiante),
                    'promedio' => round($promedio, 1),
                ], $notas);
            })
            ->values()
            ->all();
    }

    /**
     * Calcula el promedio de notas por tarea.
     *
     * @param Collection $entregas
     * @return array<int, array{id: int, titulo: string, promedio: float}>
     */
    private function promedioPorTarea(Collection $entregas): array
    {
        return $entregas
            ->groupBy('tarea_id')
            ->map(function (Collection $grupo, int $idTarea): array {
                $promedio = $grupo->reduce(function (float $acumulador, array $entrega): float {
                    return $acumulador + (float) $entrega['nota'];
                }, 0) / $grupo->count();

                return [
                    'id' => $idTarea,
                    'titulo' => $this->tareaModel->obtenerTitulo($idTarea),
                    'promedio' => round($promedio, 2),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Calcula el porcentaje de entregas atrasadas sobre el total.
     *
     * @param Collection $entregas
     */
    private function porcentajeEntregasAtrasadas(Collection $entregas): float
    {
        $total = $entregas->count();
        $atrasadas = $entregas->where('estado', 'Atrasado')->count();

        if ($total === 0) {
            return 0.0;
        }

        return round(($atrasadas / $total) * 100, 2);
    }

    /**
     * Construye la estructura final del reporte académico.
     *
     * @param Collection $entregas
     * @return array{
     *     promedio_estudiantes: array<int, array{id: int, nombre: string, promedio: float}>,
     *     promedio_tareas: array<int, array{id: int, titulo: string, promedio: float}>,
     *     porcentaje_atrasadas: float
     * }
     */
    private function construirReporte(Collection $entregas): array
    {
        return [
            'promedio_estudiantes' => $this->promedioPorEstudiante($entregas),
            'promedio_tareas' => $this->promedioPorTarea($entregas),
            'porcentaje_atrasadas' => $this->porcentajeEntregasAtrasadas($entregas),
        ];
    }
}
