<?php
/**
 * Archivo:     app/view/historial/index.php
 * Descripción: Historial de tareas (RF-10): lista paginada de la auditoría con filtros.
 * Variables:   $filas, $acciones (código => etiqueta), $filtros (q, accion, ambito),
 *              $total, $pagina, $paginas
 */
$url = fn(string $c, string $a = 'index') => BASE_URL . "index.php?c=$c&a=$a";
$h   = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');

/** Enlace a otra página conservando los filtros. */
$enlace = fn(int $p) => $url('historial') . '&' . http_build_query([
    'q' => $filtros['q'], 'accion' => $filtros['accion'], 'ambito' => $filtros['ambito'], 'pagina' => $p,
]);

$colorAccion = fn(string $a) => match (true) {
    str_starts_with($a, 'CREAR')    => 'text-bg-success',
    str_starts_with($a, 'ELIMINAR'),
    str_starts_with($a, 'QUITAR')   => 'text-bg-danger',
    str_starts_with($a, 'EDITAR'),
    str_starts_with($a, 'ESTADO')   => 'text-bg-warning',
    str_starts_with($a, 'ASIGNAR')  => 'text-bg-info',
    default                         => 'text-bg-secondary',
};

// Ventana de páginas: hasta 2 a cada lado de la actual
$desde = max(1, $pagina - 2);
$hasta = min($paginas, $pagina + 2);
?>
      <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">
          <div class="page-heading">
            <div class="page-heading-copy">
              <span class="page-icon"><i class="bi bi-clock-history" aria-hidden="true"></i></span>
              <div>
                <p class="eyebrow mb-1">Seguimiento</p>
                <h1 class="h3 mb-1">Historial</h1>
                <p class="text-muted mb-0"><?= Sesion::esAdmin() ? 'Actividad de todos los usuarios.' : 'Tu actividad y la de las tareas que compartes.' ?></p>
              </div>
            </div>
          </div>

          <section class="panel mt-3">
            <form class="row g-2 align-items-end" method="get" action="<?= BASE_URL ?>index.php">
              <input type="hidden" name="c" value="historial">
              <input type="hidden" name="a" value="index">
              <div class="col-12 col-lg-4">
                <label class="form-label small mb-1" for="hQ">Buscar</label>
                <input class="form-control" id="hQ" name="q" type="search" maxlength="100" value="<?= $h($filtros['q']) ?>" placeholder="Texto o título de tarea">
              </div>
              <div class="col-6 col-lg-3">
                <label class="form-label small mb-1" for="hAccion">Acción</label>
                <select class="form-select" id="hAccion" name="accion">
                  <option value="">Todas</option>
                  <?php foreach ($acciones as $codigo => $etiqueta): ?>
                    <option value="<?= $h($codigo) ?>"<?= $filtros['accion'] === $codigo ? ' selected' : '' ?>><?= $h($etiqueta) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-6 col-lg-3">
                <label class="form-label small mb-1" for="hAmbito">Ámbito</label>
                <select class="form-select" id="hAmbito" name="ambito">
                  <option value="tareas"<?= $filtros['ambito'] === 'tareas' ? ' selected' : '' ?>>Solo tareas</option>
                  <option value="todo"<?= $filtros['ambito'] === 'todo' ? ' selected' : '' ?>>Toda la actividad</option>
                </select>
              </div>
              <div class="col-12 col-lg-2 d-grid">
                <button class="btn btn-primary" type="submit"><i class="bi bi-funnel" aria-hidden="true"></i> Filtrar</button>
              </div>
            </form>
          </section>

          <section class="panel mt-3">
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead>
                  <tr><th scope="col">Fecha</th><th scope="col">Usuario</th><th scope="col">Acción</th><th scope="col">Detalle</th><th scope="col">Tarea</th></tr>
                </thead>
                <tbody>
                  <?php if (!$filas): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No hay movimientos que coincidan.</td></tr>
                  <?php endif; ?>
                  <?php foreach ($filas as $f): ?>
                    <tr>
                      <td class="text-nowrap"><?= $h(date('d/m/Y H:i', strtotime($f['fecha_hora']))) ?></td>
                      <td><?= $h($f['usuario']) ?></td>
                      <td><span class="badge <?= $colorAccion($f['accion']) ?>"><?= $h($acciones[$f['accion']] ?? $f['accion']) ?></span></td>
                      <td class="text-muted"><?= $h($f['descripcion']) ?></td>
                      <td>
                        <?php if (!empty($f['id_tarea'])): ?>
                          <a href="<?= $url('tarea', 'index') ?>&id=<?= (int)$f['id_tarea'] ?>" class="text-decoration-none"><?= $h($f['tarea']) ?></a>
                        <?php else: ?>
                          <span class="text-muted">—</span>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
              <span class="text-muted small"><?= $total ?> movimiento<?= $total === 1 ? '' : 's' ?> · página <?= $pagina ?> de <?= $paginas ?></span>
              <?php if ($paginas > 1): ?>
                <nav aria-label="Paginación del historial">
                  <ul class="pagination pagination-sm mb-0">
                    <li class="page-item<?= $pagina <= 1 ? ' disabled' : '' ?>"><a class="page-link" href="<?= $enlace(max(1, $pagina - 1)) ?>">Anterior</a></li>
                    <?php for ($i = $desde; $i <= $hasta; $i++): ?>
                      <li class="page-item<?= $i === $pagina ? ' active' : '' ?>"><a class="page-link" href="<?= $enlace($i) ?>"><?= $i ?></a></li>
                    <?php endfor; ?>
                    <li class="page-item<?= $pagina >= $paginas ? ' disabled' : '' ?>"><a class="page-link" href="<?= $enlace(min($paginas, $pagina + 1)) ?>">Siguiente</a></li>
                  </ul>
                </nav>
              <?php endif; ?>
            </div>
          </section>
        </div>
      </main>
