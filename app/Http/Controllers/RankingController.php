<?php

namespace App\Http\Controllers;

use App\Services\RankingEstudiantesService;
use Illuminate\Http\Request;

class RankingController extends Controller
{
    /**
     * Inyección de dependencias del controlador.
     */
    public function __construct(
        private readonly RankingEstudiantesService $rankingEstudiantesService,
    ) {
    }

    /**
     * Muestra el ranking generado por el servicio.
     */
    public function mostrarRanking()
    {
        try {
            $ranking = $this->rankingEstudiantesService->generarRanking();

            session()->flash('success', 'Ranking generado correctamente.');

            return view('ranking.index', [
                'ranking' => $ranking,
            ]);
        } catch (\Throwable $th) {
            session()->flash('error', 'No fue posible generar el ranking.');

            return view('ranking.index', [
                'ranking' => collect(),
            ]);
        }
    }

    /**
     * Mantiene compatibilidad con la ruta existente.
     */
    public function index()
    {
        return $this->mostrarRanking();
    }
}
