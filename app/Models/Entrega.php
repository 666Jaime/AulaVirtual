<?php

namespace App\Models;

use Illuminate\Support\Collection;

class Entrega
{
    /**
     * Datos simulados de entregas.
     *
     * @var array<int, array{id: int, estudiante_id: int, tarea_id: int, nota: int, estado: string, fecha_entrega: string}>
     */
    private array $entregas = [
        ['id' => 1, 'estudiante_id' => 1, 'tarea_id' => 1, 'nota' => 88, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-21'],
        ['id' => 2, 'estudiante_id' => 1, 'tarea_id' => 2, 'nota' => 74, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-23'],
        ['id' => 3, 'estudiante_id' => 1, 'tarea_id' => 3, 'nota' => 95, 'estado' => 'Atrasado', 'fecha_entrega' => '2026-07-27'],
        ['id' => 4, 'estudiante_id' => 1, 'tarea_id' => 4, 'nota' => 61, 'estado' => 'Atrasado', 'fecha_entrega' => '2026-07-29'],
        
        ['id' => 5, 'estudiante_id' => 2, 'tarea_id' => 1, 'nota' => 92, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-20'],
        ['id' => 6, 'estudiante_id' => 2, 'tarea_id' => 2, 'nota' => 78, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-22'],
        ['id' => 7, 'estudiante_id' => 2, 'tarea_id' => 3, 'nota' => 0, 'estado' => 'No presento', 'fecha_entrega' => '-'],
        ['id' => 8, 'estudiante_id' => 2, 'tarea_id' => 4, 'nota' => 84, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-26'],
        
        ['id' => 9, 'estudiante_id' => 3, 'tarea_id' => 1, 'nota' => 70, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-21'],
        ['id' => 10, 'estudiante_id' => 3, 'tarea_id' => 2, 'nota' => 91, 'estado' => 'Atrasado', 'fecha_entrega' => '2026-07-25'],
        ['id' => 11, 'estudiante_id' => 3, 'tarea_id' => 3, 'nota' => 63, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-26'],
        ['id' => 12, 'estudiante_id' => 3, 'tarea_id' => 4, 'nota' => 48, 'estado' => 'Atrasado', 'fecha_entrega' => '2026-07-29'],
        
        ['id' => 13, 'estudiante_id' => 4, 'tarea_id' => 1, 'nota' => 97, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-22'],
        ['id' => 14, 'estudiante_id' => 4, 'tarea_id' => 2, 'nota' => 42, 'estado' => 'Atrasado', 'fecha_entrega' => '2026-07-25'],
        ['id' => 15, 'estudiante_id' => 4, 'tarea_id' => 3, 'nota' => 80, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-26'],
        ['id' => 16, 'estudiante_id' => 4, 'tarea_id' => 4, 'nota' => 69, 'estado' => 'Atrasado', 'fecha_entrega' => '2026-07-29'],
        
        ['id' => 17, 'estudiante_id' => 5, 'tarea_id' => 1, 'nota' => 85, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-21'],
        ['id' => 18, 'estudiante_id' => 5, 'tarea_id' => 2, 'nota' => 86, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-23'],
        ['id' => 19, 'estudiante_id' => 5, 'tarea_id' => 3, 'nota' => 75, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-26'],
        ['id' => 20, 'estudiante_id' => 5, 'tarea_id' => 4, 'nota' => 58, 'estado' => 'Atrasado', 'fecha_entrega' => '2026-07-29'],
        
        ['id' => 21, 'estudiante_id' => 6, 'tarea_id' => 1, 'nota' => 90, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-22'],
        ['id' => 22, 'estudiante_id' => 6, 'tarea_id' => 2, 'nota' => 38, 'estado' => 'Atrasado', 'fecha_entrega' => '2026-07-25'],
        ['id' => 23, 'estudiante_id' => 6, 'tarea_id' => 3, 'nota' => 93, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-25'],
        ['id' => 24, 'estudiante_id' => 6, 'tarea_id' => 4, 'nota' => 0, 'estado' => 'No presento', 'fecha_entrega' => '-'],
        
        ['id' => 25, 'estudiante_id' => 7, 'tarea_id' => 1, 'nota' => 77, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-21'],
        ['id' => 26, 'estudiante_id' => 7, 'tarea_id' => 2, 'nota' => 65, 'estado' => 'Atrasado', 'fecha_entrega' => '2026-07-25'],
        ['id' => 27, 'estudiante_id' => 7, 'tarea_id' => 3, 'nota' => 82, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-26'],
        ['id' => 28, 'estudiante_id' => 7, 'tarea_id' => 4, 'nota' => 71, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-27'],
        
        ['id' => 29, 'estudiante_id' => 8, 'tarea_id' => 1, 'nota' => 95, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-21'],
        ['id' => 30, 'estudiante_id' => 8, 'tarea_id' => 2, 'nota' => 88, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-23'],
        ['id' => 31, 'estudiante_id' => 8, 'tarea_id' => 3, 'nota' => 0, 'estado' => 'No presento', 'fecha_entrega' => '-'],
        ['id' => 32, 'estudiante_id' => 8, 'tarea_id' => 4, 'nota' => 60, 'estado' => 'Atrasado', 'fecha_entrega' => '2026-07-29'],
        
        ['id' => 33, 'estudiante_id' => 9, 'tarea_id' => 1, 'nota' => 81, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-22'],
        ['id' => 34, 'estudiante_id' => 9, 'tarea_id' => 2, 'nota' => 79, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-24'],
        ['id' => 35, 'estudiante_id' => 9, 'tarea_id' => 3, 'nota' => 85, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-25'],
        ['id' => 36, 'estudiante_id' => 9, 'tarea_id' => 4, 'nota' => 92, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-27'],
        
        ['id' => 37, 'estudiante_id' => 10, 'tarea_id' => 1, 'nota' => 60, 'estado' => 'Atrasado', 'fecha_entrega' => '2026-07-23'],
        ['id' => 38, 'estudiante_id' => 10, 'tarea_id' => 2, 'nota' => 55, 'estado' => 'Atrasado', 'fecha_entrega' => '2026-07-25'],
        ['id' => 39, 'estudiante_id' => 10, 'tarea_id' => 3, 'nota' => 68, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-26'],
        ['id' => 40, 'estudiante_id' => 10, 'tarea_id' => 4, 'nota' => 70, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-28'],
        
        ['id' => 41, 'estudiante_id' => 11, 'tarea_id' => 1, 'nota' => 100, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-20'],
        ['id' => 42, 'estudiante_id' => 11, 'tarea_id' => 2, 'nota' => 95, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-22'],
        ['id' => 43, 'estudiante_id' => 11, 'tarea_id' => 3, 'nota' => 98, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-24'],
        ['id' => 44, 'estudiante_id' => 11, 'tarea_id' => 4, 'nota' => 90, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-26'],
        
        ['id' => 45, 'estudiante_id' => 12, 'tarea_id' => 1, 'nota' => 40, 'estado' => 'Atrasado', 'fecha_entrega' => '2026-07-23'],
        ['id' => 46, 'estudiante_id' => 12, 'tarea_id' => 2, 'nota' => 0, 'estado' => 'No presento', 'fecha_entrega' => '-'],
        ['id' => 47, 'estudiante_id' => 12, 'tarea_id' => 3, 'nota' => 50, 'estado' => 'Atrasado', 'fecha_entrega' => '2026-07-27'],
        ['id' => 48, 'estudiante_id' => 12, 'tarea_id' => 4, 'nota' => 65, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-28'],
        
        ['id' => 49, 'estudiante_id' => 13, 'tarea_id' => 1, 'nota' => 88, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-21'],
        ['id' => 50, 'estudiante_id' => 13, 'tarea_id' => 2, 'nota' => 82, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-23'],
        ['id' => 51, 'estudiante_id' => 13, 'tarea_id' => 3, 'nota' => 91, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-25'],
        ['id' => 52, 'estudiante_id' => 13, 'tarea_id' => 4, 'nota' => 0, 'estado' => 'No presento', 'fecha_entrega' => '-'],
        
        ['id' => 53, 'estudiante_id' => 14, 'tarea_id' => 1, 'nota' => 73, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-22'],
        ['id' => 54, 'estudiante_id' => 14, 'tarea_id' => 2, 'nota' => 76, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-24'],
        ['id' => 55, 'estudiante_id' => 14, 'tarea_id' => 3, 'nota' => 69, 'estado' => 'Atrasado', 'fecha_entrega' => '2026-07-27'],
        ['id' => 56, 'estudiante_id' => 14, 'tarea_id' => 4, 'nota' => 80, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-28'],
        
        ['id' => 57, 'estudiante_id' => 15, 'tarea_id' => 1, 'nota' => 94, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-21'],
        ['id' => 58, 'estudiante_id' => 15, 'tarea_id' => 2, 'nota' => 89, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-23'],
        ['id' => 59, 'estudiante_id' => 15, 'tarea_id' => 3, 'nota' => 96, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-25'],
        ['id' => 60, 'estudiante_id' => 15, 'tarea_id' => 4, 'nota' => 87, 'estado' => 'Presento', 'fecha_entrega' => '2026-07-27'],
    ];


    /**
     * Obtiene todas las entregas simuladas.
     */
    public function obtenerEntregas(): Collection
    {
        return collect($this->entregas)->values();
    }

    /**
     * Retorna la colección principal de entregas.
     */
    public function obtenerCollection(): Collection
    {
        return $this->obtenerEntregas();
    }

    /**
     * Busca una entrega por su identificador.
     */
    public function buscarPorId(int $id): Collection
    {
        return $this->obtenerEntregas()
            ->where('id', $id)
            ->values();
    }

    /**
     * Obtiene entregas filtradas por estado.
     */
    public function obtenerEntregasPorEstado(string $estado): Collection
    {
        return $this->obtenerEntregas()
            ->where('estado', $estado)
            ->values();
    }

    /**
     * Obtiene entregas filtradas por estudiante.
     */
    public function obtenerEntregasPorEstudiante(int $idEstudiante): Collection
    {
        return $this->obtenerEntregas()
            ->where('estudiante_id', $idEstudiante)
            ->values();
    }

    /**
     * Obtiene entregas filtradas por tarea.
     */
    public function obtenerEntregasPorTarea(int $idTarea): Collection
    {
        return $this->obtenerEntregas()
            ->where('tarea_id', $idTarea)
            ->values();
    }

    /**
     * Cuenta la cantidad total de entregas simuladas.
     */
    public function contarEntregas(): int
    {
        return $this->obtenerEntregas()->count();
    }

    /**
     * Verifica si existe una entrega por su identificador.
     */
    public function existeEntrega(int $id): bool
    {
        return $this->buscarPorId($id)->isNotEmpty();
    }
}
