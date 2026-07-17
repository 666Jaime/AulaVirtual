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
        ['id' => 1, 'estudiante_id' => 1, 'tarea_id' => 1, 'nota' => 18, 'estado' => 'Entregado', 'fecha_entrega' => '2026-07-21'],
        ['id' => 2, 'estudiante_id' => 2, 'tarea_id' => 2, 'nota' => 14, 'estado' => 'Entregado', 'fecha_entrega' => '2026-07-23'],
        ['id' => 3, 'estudiante_id' => 3, 'tarea_id' => 3, 'nota' => 21, 'estado' => 'Pendiente', 'fecha_entrega' => '2026-07-27'],
        ['id' => 4, 'estudiante_id' => 4, 'tarea_id' => 4, 'nota' => 16, 'estado' => 'Atrasado', 'fecha_entrega' => '2026-07-29'],
        ['id' => 5, 'estudiante_id' => 5, 'tarea_id' => 5, 'nota' => 20, 'estado' => 'Entregado', 'fecha_entrega' => '2026-07-25'],
        ['id' => 6, 'estudiante_id' => 6, 'tarea_id' => 1, 'nota' => 17, 'estado' => 'Entregado', 'fecha_entrega' => '2026-07-22'],
        ['id' => 7, 'estudiante_id' => 7, 'tarea_id' => 2, 'nota' => 12, 'estado' => 'Pendiente', 'fecha_entrega' => '2026-07-24'],
        ['id' => 8, 'estudiante_id' => 8, 'tarea_id' => 3, 'nota' => 19, 'estado' => 'Entregado', 'fecha_entrega' => '2026-07-26'],
        ['id' => 9, 'estudiante_id' => 1, 'tarea_id' => 4, 'nota' => 15, 'estado' => 'Entregado', 'fecha_entrega' => '2026-07-28'],
        ['id' => 10, 'estudiante_id' => 2, 'tarea_id' => 5, 'nota' => 22, 'estado' => 'Atrasado', 'fecha_entrega' => '2026-07-31'],
        ['id' => 11, 'estudiante_id' => 3, 'tarea_id' => 1, 'nota' => 13, 'estado' => 'Entregado', 'fecha_entrega' => '2026-07-21'],
        ['id' => 12, 'estudiante_id' => 4, 'tarea_id' => 2, 'nota' => 11, 'estado' => 'Pendiente', 'fecha_entrega' => '2026-07-24'],
        ['id' => 13, 'estudiante_id' => 5, 'tarea_id' => 3, 'nota' => 23, 'estado' => 'Entregado', 'fecha_entrega' => '2026-07-26'],
        ['id' => 14, 'estudiante_id' => 6, 'tarea_id' => 4, 'nota' => 10, 'estado' => 'Atrasado', 'fecha_entrega' => '2026-07-28'],
        ['id' => 15, 'estudiante_id' => 7, 'tarea_id' => 5, 'nota' => 18, 'estado' => 'Entregado', 'fecha_entrega' => '2026-07-30'],
        ['id' => 16, 'estudiante_id' => 8, 'tarea_id' => 1, 'nota' => 16, 'estado' => 'Pendiente', 'fecha_entrega' => '2026-07-22'],
        ['id' => 17, 'estudiante_id' => 1, 'tarea_id' => 2, 'nota' => 9, 'estado' => 'Atrasado', 'fecha_entrega' => '2026-07-23'],
        ['id' => 18, 'estudiante_id' => 2, 'tarea_id' => 3, 'nota' => 20, 'estado' => 'Entregado', 'fecha_entrega' => '2026-07-26'],
        ['id' => 19, 'estudiante_id' => 3, 'tarea_id' => 4, 'nota' => 17, 'estado' => 'Entregado', 'fecha_entrega' => '2026-07-28'],
        ['id' => 20, 'estudiante_id' => 4, 'tarea_id' => 5, 'nota' => 14, 'estado' => 'Pendiente', 'fecha_entrega' => '2026-07-30'],
        ['id' => 21, 'estudiante_id' => 5, 'tarea_id' => 1, 'nota' => 19, 'estado' => 'Entregado', 'fecha_entrega' => '2026-07-21'],
        ['id' => 22, 'estudiante_id' => 6, 'tarea_id' => 2, 'nota' => 8, 'estado' => 'Atrasado', 'fecha_entrega' => '2026-07-24'],
        ['id' => 23, 'estudiante_id' => 7, 'tarea_id' => 3, 'nota' => 22, 'estado' => 'Entregado', 'fecha_entrega' => '2026-07-26'],
        ['id' => 24, 'estudiante_id' => 8, 'tarea_id' => 4, 'nota' => 15, 'estado' => 'Pendiente', 'fecha_entrega' => '2026-07-28'],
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
