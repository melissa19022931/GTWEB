<?php
/**
 * Archivo:     app/controller/ReporteController.php
 * Descripción: Reportes de progreso (RF-07). Página con los datos ya calculados.
 */
require_once APP_PATH . '/controller/ControllerPrivado.php';
require_once APP_PATH . '/model/Reporte.php';

class ReporteController extends ControllerPrivado
{
    public function index(): void
    {
        $modelo  = new Reporte();
        $id      = Sesion::id();
        $esAdmin = Sesion::esAdmin();

        $this->vistaInterna('reporte/index', [
            'titulo'       => 'Reportes',
            'resumen'      => $modelo->resumen($id, $esAdmin),
            'porCategoria' => $modelo->porCategoria($id, $esAdmin),
            'porPrioridad' => $modelo->porPrioridad($id, $esAdmin),
            'porMes'       => $modelo->completadasPorMes($id, $esAdmin),
        ]);
    }
}
