<?php

namespace App\Models;

use Illuminate\Support\Collection;

class Estudiante
{
    /**
     * Datos simulados de estudiantes.
     *
     * @var array<int, array{id: int, nombre: string, correo: string, carrera: string, semestre: int}>
     */
    private array $estudiantes = [
        [
            'id' => 1,
            'nombre' => 'Ana María López',
            'correo' => 'ana.lopez@aulavirtual.edu',
            'carrera' => 'Ingeniería de Sistemas',
            'semestre' => 6,
        ],
        [
            'id' => 2,
            'nombre' => 'Carlos Eduardo Pérez',
            'correo' => 'carlos.perez@aulavirtual.edu',
            'carrera' => 'Diseño Gráfico',
            'semestre' => 4,
        ],
        [
            'id' => 3,
            'nombre' => 'María Fernanda Rojas',
            'correo' => 'maria.rojas@aulavirtual.edu',
            'carrera' => 'Administración',
            'semestre' => 5,
        ],
        [
            'id' => 4,
            'nombre' => 'José Luis García',
            'correo' => 'jose.garcia@aulavirtual.edu',
            'carrera' => 'Arquitectura',
            'semestre' => 7,
        ],
        [
            'id' => 5,
            'nombre' => 'Lucía Fernanda Torres',
            'correo' => 'lucia.torres@aulavirtual.edu',
            'carrera' => 'Contabilidad',
            'semestre' => 3,
        ],
        [
            'id' => 6,
            'nombre' => 'Diego Alejandro Salazar',
            'correo' => 'diego.salazar@aulavirtual.edu',
            'carrera' => 'Ingeniería Civil',
            'semestre' => 8,
        ],
        [
            'id' => 7,
            'nombre' => 'Sofía Valentina Castro',
            'correo' => 'sofia.castro@aulavirtual.edu',
            'carrera' => 'Psicología',
            'semestre' => 2,
        ],
        [
            'id' => 8,
            'nombre' => 'Miguel Ángel Morales',
            'correo' => 'miguel.morales@aulavirtual.edu',
            'carrera' => 'Telecomunicaciones',
            'semestre' => 6,
        ],
    ];

    /**
     * Obtiene toda la colección de estudiantes simulados.
     */
    public function obtenerEstudiantes(): Collection
    {
        return collect($this->estudiantes)->values();
    }

    /**
     * Busca un estudiante por su identificador.
     */
    public function buscarPorId(int $id): Collection
    {
        return $this->obtenerEstudiantes()
            ->where('id', $id)
            ->values();
    }

    /**
     * Obtiene el nombre de un estudiante por su identificador.
     */
    public function obtenerNombre(int $id): string
    {
        return $this->buscarPorId($id)->first()['nombre'] ?? '';
    }

    /**
     * Verifica si existe un estudiante por su identificador.
     */
    public function existeEstudiante(int $id): bool
    {
        return $this->buscarPorId($id)->isNotEmpty();
    }

    /**
     * Cuenta la cantidad total de estudiantes simulados.
     */
    public function contarEstudiantes(): int
    {
        return $this->obtenerEstudiantes()->count();
    }
}
