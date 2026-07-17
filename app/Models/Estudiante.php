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
        ['id' =>  1, 'nombre' => 'Ana María López',       'correo' => 'ana.lopez@sistemas.edu',       'carrera' => 'Ingeniería de Sistemas', 'semestre' => 6],
        ['id' =>  2, 'nombre' => 'Carlos Eduardo Pérez',  'correo' => 'carlos.perez@sistemas.edu',    'carrera' => 'Ingeniería de Sistemas', 'semestre' => 4],
        ['id' =>  3, 'nombre' => 'María Fernanda Rojas',  'correo' => 'maria.rojas@sistemas.edu',     'carrera' => 'Ingeniería de Sistemas', 'semestre' => 5],
        ['id' =>  4, 'nombre' => 'José Luis García',      'correo' => 'jose.garcia@sistemas.edu',     'carrera' => 'Ingeniería de Sistemas', 'semestre' => 7],
        ['id' =>  5, 'nombre' => 'Lucía Fernanda Torres', 'correo' => 'lucia.torres@sistemas.edu',    'carrera' => 'Ingeniería de Sistemas', 'semestre' => 3],
        ['id' =>  6, 'nombre' => 'Diego Alejandro Salazar','correo' => 'diego.salazar@sistemas.edu',  'carrera' => 'Ingeniería de Sistemas', 'semestre' => 8],
        ['id' =>  7, 'nombre' => 'Sofía Valentina Castro','correo' => 'sofia.castro@sistemas.edu',    'carrera' => 'Ingeniería de Sistemas', 'semestre' => 6],
        ['id' =>  8, 'nombre' => 'Miguel Ángel Morales',  'correo' => 'miguel.morales@sistemas.edu',  'carrera' => 'Ingeniería de Sistemas', 'semestre' => 5],
        ['id' =>  9, 'nombre' => 'Elena Vásquez',         'correo' => 'elena.vasquez@sistemas.edu',   'carrera' => 'Ingeniería de Sistemas', 'semestre' => 4],
        ['id' => 10, 'nombre' => 'Roberto Ortega',        'correo' => 'roberto.ortega@sistemas.edu',  'carrera' => 'Ingeniería de Sistemas', 'semestre' => 7],
        ['id' => 11, 'nombre' => 'Carla Jiménez',         'correo' => 'carla.jimenez@sistemas.edu',   'carrera' => 'Ingeniería de Sistemas', 'semestre' => 8],
        ['id' => 12, 'nombre' => 'Javier Méndez',         'correo' => 'javier.mendez@sistemas.edu',   'carrera' => 'Ingeniería de Sistemas', 'semestre' => 3],
        ['id' => 13, 'nombre' => 'Gabriela Ríos',         'correo' => 'gabriela.rios@sistemas.edu',   'carrera' => 'Ingeniería de Sistemas', 'semestre' => 6],
        ['id' => 14, 'nombre' => 'Tomás Navarro',         'correo' => 'tomas.navarro@sistemas.edu',   'carrera' => 'Ingeniería de Sistemas', 'semestre' => 5],
        ['id' => 15, 'nombre' => 'Valeria Campos',        'correo' => 'valeria.campos@sistemas.edu',  'carrera' => 'Ingeniería de Sistemas', 'semestre' => 4],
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
