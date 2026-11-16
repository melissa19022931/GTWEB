<?php
/**
 * Archivo:     app/view/reporte/index.php
 * Descripción: Reportes de progreso (RF-07): totales, avance por categoría y prioridad,
 *              y tareas completadas por mes. Las barras son Bootstrap (sin librerías extra).
 * Variables:   $resumen, $porCategoria, $porPrioridad, $porMes
 */
$h   = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
$pct = fn(int $parte, int $todo) => $todo > 0 ? (int)round($parte * 100 / $todo) : 0;

$total      = $resumen['total'];
$porcentaje = $pct($resumen['completadas'], $total);

$meses  = ['01' => 'Ene', '02' => 'Feb', '03' => 'Mar', '04' => 'Abr', '05' => 'May', '06' => 'Jun',
           '07' => 'Jul', '08' => 'Ago', '09' => 'Sep', '10' => 'Oct', '11' => 'Nov', '12' => 'Dic'];
$maxMes = 1;
foreach ($porMes as $m) {
    $maxMes = max($maxMes, $m['total']);
}
?>
      <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">
          <div class="page-heading">
            <div class="page-heading-copy">
              <span class="page-icon"><i class="bi bi-bar-chart-line" aria-hidden="true"></i></span>
              <div>
                <p class="eyebrow mb-1">Seguimiento</p>
                <h1 class="h3 mb-1">Reportes de progreso</h1>
                <p class="text-muted mb-0"><?= Sesion::esAdmin() ? 'Datos de todas las tareas del sistema.' : 'Datos de tus tareas y las que te asignaron.' ?></p>
              </div>
            </div>
            <div class="heading-actions">
              <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()"><i class="bi bi-printer" aria-hidden="true"></i> Imprimir</button>
            </div>
          </div>

          <section class="row g-3 mt-1" aria-label="Totales">
            <div class="col-6 col-xl">
              <article class="metric-card metric-primary">
                <div class="metric-top"><span class="metric-label">Total</span><span class="metric-icon"><i class="bi bi-list-task" aria-hidden="true"></i></span></div>
                <div class="metric-value"><?= $total ?></div>
              </article>
            </div>
            <div class="col-6 col-xl">
              <article class="metric-card metric-primary">
                <div class="metric-top"><span class="metric-label">Pendientes</span><span class="metric-icon"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span></div>
                <div class="metric-value"><?= $resumen['pendientes'] ?></div>
              </article>
            </div>
            <div class="col-6 col-xl">
              <article class="metric-card metric-warning">
                <div class="metric-top"><span class="metric-label">En progreso</span><span class="metric-icon"><i class="bi bi-arrow-repeat" aria-hidden="true"></i></span></div>
                <div class="metric-value"><?= $resumen['en_progreso'] ?></div>
              </article>
            </div>
            <div class="col-6 col-xl">
              <article class="metric-card metric-success">
                <div class="metric-top"><span class="metric-label">Completadas</span><span class="metric-icon"><i class="bi bi-check2-circle" aria-hidden="true"></i></span></div>
                <div class="metric-value"><?= $resumen['completadas'] ?></div>
              </article>
            </div>
            <div class="col-12 col-xl">
              <article class="metric-card metric-danger">
                <div class="metric-top"><span class="metric-label">Vencidas</span><span class="metric-icon"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i></span></div>
                <div class="metric-value"><?= $resumen['vencidas'] ?></div>
              </article>
            </div>
          </section>

          <section class="panel mt-3">
            <div class="panel-header">
              <div>
                <h2 class="h5 mb-1 section-title"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i><span>Avance general</span></h2>
                <p class="text-muted mb-0"><?= $resumen['completadas'] ?> de <?= $total ?> tareas completadas (<?= $porcentaje ?>%).</p>
              </div>
            </div>
            <div class="progress" role="progressbar" aria-label="Avance general" aria-valuenow="<?= $porcentaje ?>" aria-valuemin="0" aria-valuemax="100" style="height: 16px;">
              <div class="progress-bar bg-success" style="width: <?= $porcentaje ?>%"><?= $porcentaje ?>%</div>
            </div>
          </section>

          <section class="row g-3 mt-1">
            <div class="col-12 col-xl-6">
              <div class="panel h-100">
                <div class="panel-header">
                  <h2 class="h5 mb-1 section-title"><i class="bi bi-tags" aria-hidden="true"></i><span>Por categoría</span></h2>
                </div>
                <?php if (!$porCategoria): ?>
                  <p class="text-muted mb-0">Aún no hay tareas.</p>
                <?php endif; ?>
                <?php foreach ($porCategoria as $f): $t = (int)$f['total']; $c = (int)$f['completadas']; $p = $pct($c, $t); ?>
                  <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                      <span class="fw-semibold"><?= $h($f['categoria']) ?></span>
                      <span class="text-muted"><?= $c ?>/<?= $t ?> (<?= $p ?>%)</span>
                    </div>
                    <div class="progress" role="progressbar" aria-label="<?= $h($f['categoria']) ?>" aria-valuenow="<?= $p ?>" aria-valuemin="0" aria-valuemax="100" style="height: 10px;">
                      <div class="progress-bar bg-success" style="width: <?= $p ?>%"></div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="col-12 col-xl-6">
              <div class="panel h-100">
                <div class="panel-header">
                  <h2 class="h5 mb-1 section-title"><i class="bi bi-flag" aria-hidden="true"></i><span>Por prioridad</span></h2>
                </div>
                <?php if (!$porPrioridad): ?>
                  <p class="text-muted mb-0">Aún no hay tareas.</p>
                <?php endif; ?>
                <?php foreach ($porPrioridad as $f): $t = (int)$f['total']; $c = (int)$f['completadas']; $p = $pct($c, $t); ?>
                  <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                      <span class="fw-semibold"><?= $h($f['prioridad']) ?></span>
                      <span class="text-muted"><?= $c ?>/<?= $t ?> (<?= $p ?>%)</span>
                    </div>
                    <div class="progress" role="progressbar" aria-label="Prioridad <?= $h($f['prioridad']) ?>" aria-valuenow="<?= $p ?>" aria-valuemin="0" aria-valuemax="100" style="height: 10px;">
                      <div class="progress-bar bg-success" style="width: <?= $p ?>%"></div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </section>

          <section class="panel mt-3">
            <div class="panel-header">
              <div>
                <h2 class="h5 mb-1 section-title"><i class="bi bi-calendar-check" aria-hidden="true"></i><span>Completadas por mes</span></h2>
                <p class="text-muted mb-0">Últimos 6 meses.</p>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead><tr><th scope="col" style="width: 110px;">Mes</th><th scope="col">Tareas completadas</th><th scope="col" class="text-end" style="width: 80px;">Total</th></tr></thead>
                <tbody>
                  <?php foreach ($porMes as $m):
                      [$anio, $mes] = explode('-', $m['mes']);
                      $ancho = (int)round($m['total'] * 100 / $maxMes); ?>
                    <tr>
                      <td><?= $h(($meses[$mes] ?? $mes) . ' ' . $anio) ?></td>
                      <td>
                        <div class="progress" role="progressbar" aria-label="<?= $h(($meses[$mes] ?? $mes) . ' ' . $anio) ?>" aria-valuenow="<?= $ancho ?>" aria-valuemin="0" aria-valuemax="100" style="height: 10px;">
                          <div class="progress-bar" style="width: <?= $ancho ?>%"></div>
                        </div>
                      </td>
                      <td class="text-end fw-semibold"><?= $m['total'] ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </section>
        </div>
      </main>
