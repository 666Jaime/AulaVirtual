<?php

namespace App\Http\Controllers;

use App\Services\ReporteAulaVirtualComponent;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    /**
     * Inyección de dependencias del controlador.
     */
    public function __construct(
        private readonly ReporteAulaVirtualComponent $reporteAulaVirtualComponent,
    ) {
    }

    /**
     * Muestra el reporte académico generado por el componente.
     */
    public function mostrarReporte()
    {
        try {
            $reporte = $this->reporteAulaVirtualComponent->generarReporte();

            session()->flash('success', 'Reporte generado correctamente.');

            return view('reportes.index', [
                'reporte' => $reporte,
            ]);
        } catch (\Throwable $th) {
            session()->flash('error', 'No fue posible generar el reporte.');

            return view('reportes.index', [
                'reporte' => [],
            ]);
        }
    }

    /**
     * Mantiene compatibilidad con la ruta existente.
     */
    public function index()
    {
        return $this->mostrarReporte();
    }
}
