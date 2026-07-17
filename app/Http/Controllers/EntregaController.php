<?php

namespace App\Http\Controllers;

use App\Models\Entrega;
use App\Models\Estudiante;
use App\Models\Tarea;
use App\Services\EntregaFilterService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class EntregaController extends Controller
{
    /**
     * Inyección de dependencias del controlador.
     */
    public function __construct(
        private readonly EntregaFilterService $entregaFilterService,
        private readonly Entrega $entregaModel,
        private readonly Estudiante $estudianteModel,
        private readonly Tarea $tareaModel,
    ) {
    }

    /**
     * Muestra la vista de filtro con los datos base.
     */
    public function mostrarFiltro()
    {
        return view('entregas.index', [
            'estudiantes' => $this->estudianteModel->obtenerEstudiantes(),
            'tareas' => $this->tareaModel->obtenerTareas(),
            'entregas' => $this->entregaModel->obtenerCollection(),
            'criterios' => [],
        ]);
    }

    /**
     * Aplica los criterios recibidos y envía la respuesta a la vista.
     */
    public function filtrar(Request $request)
    {
        $criterios = [
            'estudiante' => $request->filled('estudiante') ? (int) $request->get('estudiante') : null,
            'tarea' => $request->filled('tarea') ? (int) $request->get('tarea') : null,
            'estado' => $request->filled('estado') ? trim((string) $request->get('estado')) : null,
        ];

        $entregas = $this->entregaFilterService->filtrarEntregas($criterios);

        if ($entregas->isNotEmpty()) {
            session()->flash('success', 'Filtro aplicado correctamente.');
        } else {
            session()->flash('warning', 'No se encontraron entregas con los criterios seleccionados.');
        }

        return view('entregas.index', [
            'estudiantes' => $this->estudianteModel->obtenerEstudiantes(),
            'tareas' => $this->tareaModel->obtenerTareas(),
            'entregas' => $entregas,
            'criterios' => $criterios,
        ]);
    }

    /**
     * Mantiene compatibilidad con la ruta existente.
     */
    public function index()
    {
        return $this->mostrarFiltro();
    }
}
