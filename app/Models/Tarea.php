<?php

namespace App\Models;

use Illuminate\Support\Collection;

class Tarea
{
    /**
     * Datos simulados de tareas.
     *
     * @var array<int, array{id: int, titulo: string, descripcion: string, fecha_limite: string, puntaje_maximo: int}>
     */
    private array $tareas = [
        [
            'id' => 1,
            'titulo' => 'Ensayo sobre Laravel',
            'descripcion' => 'Redactar una síntesis de los conceptos básicos de Laravel.',
            'fecha_limite' => '2026-07-22',
            'puntaje_maximo' => 20,
        ],
        [
            'id' => 2,
            'titulo' => 'Cuestionario de PHP',
            'descripcion' => 'Resolver ejercicios prácticos sobre tipos, funciones y arrays.',
            'fecha_limite' => '2026-07-24',
            'puntaje_maximo' => 15,
        ],
        [
            'id' => 3,
            'titulo' => 'Proyecto HTML/CSS',
            'descripcion' => 'Diseñar una interfaz moderna usando HTML semántico y CSS estructurado.',
            'fecha_limite' => '2026-07-26',
            'puntaje_maximo' => 25,
        ],
        [
            'id' => 4,
            'titulo' => 'Mapa mental del MVC',
            'descripcion' => 'Representar la arquitectura MVC con ejemplos claros del proyecto actual.',
            'fecha_limite' => '2026-07-28',
            'puntaje_maximo' => 18,
        ],
        [
            'id' => 5,
            'titulo' => 'Práctica de Blade',
            'descripcion' => 'Crear plantillas reutilizables y componentes básicos en Blade.',
            'fecha_limite' => '2026-07-30',
            'puntaje_maximo' => 22,
        ],
    ];

    /**
     * Obtiene toda la colección de tareas simuladas.
     */
    public function obtenerTareas(): Collection
    {
        return collect($this->tareas)->values();
    }

    /**
     * Busca una tarea por su identificador.
     */
    public function buscarPorId(int $id): Collection
    {
        return $this->obtenerTareas()
            ->where('id', $id)
            ->values();
    }

    /**
     * Obtiene el título de una tarea por su identificador.
     */
    public function obtenerTitulo(int $id): string
    {
        return $this->buscarPorId($id)->first()['titulo'] ?? '';
    }

    /**
     * Verifica si existe una tarea por su identificador.
     */
    public function existeTarea(int $id): bool
    {
        return $this->buscarPorId($id)->isNotEmpty();
    }

    /**
     * Cuenta la cantidad total de tareas simuladas.
     */
    public function contarTareas(): int
    {
        return $this->obtenerTareas()->count();
    }
}
