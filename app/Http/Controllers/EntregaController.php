<?php

namespace App\Http\Controllers;

use App\Models\Entrega;
use App\Models\Estudiante;
use App\Models\Tarea;
use App\Services\EntregaFilterService;
use Illuminate\Http\Request;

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
     * Punto de entrada único: detecta si hay criterios GET y filtra,
     * de lo contrario muestra todas las entregas sin filtro.
     */
    public function index(Request $request)
    {
        $criterios = [
            'estudiante' => $request->filled('estudiante') ? trim((string) $request->get('estudiante')) : null,
            'tarea'      => $request->filled('tarea')      ? (int) $request->get('tarea')      : null,
            'estado'     => $request->filled('estado')     ? trim((string) $request->get('estado')) : null,
        ];

        $hayFiltros = array_filter($criterios, fn($v) => $v !== null && $v !== '');

        if (!empty($hayFiltros)) {
            // Aplica filtros y lanza mensaje de resultado
            $entregas = $this->entregaFilterService->filtrarEntregas($criterios);

            if ($entregas->isNotEmpty()) {
                session()->flash('success', "Se encontraron {$entregas->count()} entrega(s) con los criterios seleccionados.");
            } else {
                session()->flash('warning', 'No se encontraron entregas con los criterios seleccionados. Intenta con otros filtros.');
            }
        } else {
            // Sin filtros: muestra todas
            $entregas = $this->entregaModel->obtenerCollection();
        }

        // Ordenar estudiantes por apellido A-Z
        $estudiantesOrdenados = $this->estudianteModel->obtenerEstudiantes()
            ->sortBy(function ($e) {
                $partes = explode(' ', $e['nombre']);
                return iconv('UTF-8', 'ASCII//TRANSLIT', strtolower(end($partes)));
            })
            ->values();

        return view('entregas.index', [
            'estudiantes' => $estudiantesOrdenados,
            'tareas'      => $this->tareaModel->obtenerTareas(),
            'entregas'    => $entregas,
            'criterios'   => $criterios,
        ]);
    }
}
