<?php
/**
 * Archivo:     app/view/home/index.php
 * Descripción: Panel principal: resumen de tareas por estado y próximas fechas límite.
 * Variables:   $resumen (total, pendientes, en_progreso, completadas, vencidas), $proximas
 */
$url = fn(string $c, string $a = 'index') => BASE_URL . "index.php?c=$c&a=$a";
$h   = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');

$total      = $resumen['total'];
$porcentaje = $total > 0 ? (int)round($resumen['completadas'] * 100 / $total) : 0;
$claseBadge = ['Alta' => 'text-bg-danger', 'Media' => 'text-bg-warning', 'Baja' => 'text-bg-secondary'];
?>
      <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">
          <div class="page-heading">
            <div class="page-heading-copy">
              <span class="page-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
              <div>
                <p class="eyebrow mb-1">Resumen</p>
                <h1 class="h3 mb-1">Panel</h1>
                <p class="text-muted mb-0">
                  Hola, <?= $h(Sesion::nombre()) ?>.
                  <?= Sesion::esAdmin() ? 'Estás viendo las tareas de todo el sistema.' : 'Este es el estado de tus tareas.' ?>
                </p>
              </div>
            </div>
            <div class="heading-actions">
              <a class="btn btn-outline-secondary btn-sm" href="<?= $url('reporte') ?>"><i class="bi bi-bar-chart-line" aria-hidden="true"></i> Ver reportes</a>
              <a class="btn btn-primary btn-sm" href="<?= $url('tarea') ?>"><i class="bi bi-plus-lg" aria-hidden="true"></i> Ir a mis tareas</a>
            </div>
          </div>

          <section class="row g-3 mt-1" aria-label="Resumen de tareas">
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="metric-card metric-primary">
                <div class="metric-top">
                  <span class="metric-label">Pendientes</span>
                  <span class="metric-icon"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span>
                </div>
                <div class="metric-value"><?= $resumen['pendientes'] ?></div>
                <div class="metric-meta"><span>por iniciar</span></div>
              </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="metric-card metric-warning">
                <div class="metric-top">
                  <span class="metric-label">En progreso</span>
                  <span class="metric-icon"><i class="bi bi-arrow-repeat" aria-hidden="true"></i></span>
                </div>
                <div class="metric-value"><?= $resumen['en_progreso'] ?></div>
                <div class="metric-meta"><span>en marcha</span></div>
              </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="metric-card metric-success">
                <div class="metric-top">
                  <span class="metric-label">Completadas</span>
                  <span class="metric-icon"><i class="bi bi-check2-circle" aria-hidden="true"></i></span>
                </div>
                <div class="metric-value"><?= $resumen['completadas'] ?></div>
                <div class="metric-meta"><span class="text-success"><?= $porcentaje ?>%</span><span>del total</span></div>
              </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="metric-card metric-danger">
                <div class="metric-top">
                  <span class="metric-label">Vencidas</span>
                  <span class="metric-icon"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i></span>
                </div>
                <div class="metric-value"><?= $resumen['vencidas'] ?></div>
                <div class="metric-meta">
                  <span class="<?= $resumen['vencidas'] > 0 ? 'text-danger' : 'text-success' ?>"><?= $resumen['vencidas'] > 0 ? 'requieren atención' : 'todo al día' ?></span>
                </div>
              </article>
            </div>
          </section>

          <section class="panel mt-3">
            <div class="panel-header">
              <div>
                <h2 class="h5 mb-1 section-title"><i class="bi bi-graph-up-arrow" aria-hidden="true"></i><span>Progreso general</span></h2>
                <p class="text-muted mb-0"><?= $resumen['completadas'] ?> de <?= $total ?> tareas completadas.</p>
              </div>
            </div>
            <div class="progress" role="progressbar" aria-label="Progreso general" aria-valuenow="<?= $porcentaje ?>" aria-valuemin="0" aria-valuemax="100" style="height: 14px;">
              <div class="progress-bar bg-success" style="width: <?= $porcentaje ?>%"><?= $porcentaje ?>%</div>
            </div>
          </section>

          <section class="panel mt-3">
            <div class="panel-header">
              <div>
                <h2 class="h5 mb-1 section-title"><i class="bi bi-calendar-event" aria-hidden="true"></i><span>Próximas fechas límite</span></h2>
                <p class="text-muted mb-0">Tareas sin completar, ordenadas por fecha.</p>
              </div>
              <a class="btn btn-outline-secondary btn-sm" href="<?= $url('calendario') ?>">Ver calendario</a>
            </div>
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead>
                  <tr><th scope="col">Tarea</th><th scope="col">Categoría</th><th scope="col">Prioridad</th><th scope="col">Estado</th><th scope="col">Vence</th></tr>
                </thead>
                <tbody>
                  <?php if (!$proximas): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No tienes tareas con fecha límite pendientes.</td></tr>
                  <?php endif; ?>
                  <?php foreach ($proximas as $t): ?>
                    <tr>
                      <td class="fw-semibold"><a href="<?= $url('tarea', 'index') ?>&id=<?= (int)$t['id_tarea'] ?>" class="text-decoration-none"><?= $h($t['titulo']) ?></a></td>
                      <td><?= $h($t['categoria']) ?></td>
                      <td><span class="badge <?= $claseBadge[$t['prioridad']] ?? 'text-bg-secondary' ?>"><?= $h($t['prioridad']) ?></span></td>
                      <td><?= $h($t['estado']) ?></td>
                      <td class="<?= (int)$t['vencida'] === 1 ? 'text-danger fw-semibold' : '' ?>">
                        <?= $h(date('d/m/Y H:i', strtotime($t['fecha_limite']))) ?>
                        <?php if ((int)$t['vencida'] === 1): ?><span class="badge text-bg-danger ms-1">Vencida</span><?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </section>
        </div>
      </main>
