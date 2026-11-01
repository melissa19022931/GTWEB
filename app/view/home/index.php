<?php
/**
 * Archivo:     app/view/home/index.php
 * Descripción: Panel principal. Solo el contenido; el layout lo pone Controller::vista().
 * TODO:        reemplazar los valores de ejemplo por datos reales del modelo Tarea.
 */
$url = fn(string $c, string $a = 'index') => BASE_URL . "index.php?c=$c&a=$a";
?>
      <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">
          <div class="page-heading">
            <div class="page-heading-copy">
              <span class="page-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
              <div>
                <p class="eyebrow mb-1">Resumen</p>
                <h1 class="h3 mb-1">Panel</h1>
                <p class="text-muted mb-0">Revisa el estado de tus tareas y lo que vence pronto.</p>
              </div>
            </div>
            <div class="heading-actions">
              <a class="btn btn-primary btn-sm" href="<?= $url('tarea', 'crear') ?>"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nueva tarea</a>
            </div>
          </div>

          <section class="row g-3 mt-1" aria-label="Resumen de tareas">
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="metric-card metric-primary">
                <div class="metric-top"><span class="metric-label">Pendientes</span><span class="metric-icon"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span></div>
                <div class="metric-value"><?= $resumen['pendientes'] ?? 0 ?></div>
                <div class="metric-meta"><span>por comenzar</span></div>
              </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="metric-card metric-warning">
                <div class="metric-top"><span class="metric-label">En progreso</span><span class="metric-icon"><i class="bi bi-arrow-repeat" aria-hidden="true"></i></span></div>
                <div class="metric-value"><?= $resumen['progreso'] ?? 0 ?></div>
                <div class="metric-meta"><span>en desarrollo</span></div>
              </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="metric-card metric-success">
                <div class="metric-top"><span class="metric-label">Completadas</span><span class="metric-icon"><i class="bi bi-check2-circle" aria-hidden="true"></i></span></div>
                <div class="metric-value"><?= $resumen['completadas'] ?? 0 ?></div>
                <div class="metric-meta"><span>terminadas</span></div>
              </article>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
              <article class="metric-card metric-danger">
                <div class="metric-top"><span class="metric-label">Atrasadas</span><span class="metric-icon"><i class="bi bi-exclamation-octagon" aria-hidden="true"></i></span></div>
                <div class="metric-value"><?= $resumen['atrasadas'] ?? 0 ?></div>
                <div class="metric-meta"><span class="text-danger">requieren atención</span></div>
              </article>
            </div>
          </section>

          <section class="panel mt-3">
            <div class="panel-header">
              <div>
                <h2 class="h5 mb-1 section-title"><i class="bi bi-list-check" aria-hidden="true"></i><span>Próximas tareas</span></h2>
                <p class="text-muted mb-0">Las que vencen primero.</p>
              </div>
              <a class="btn btn-outline-secondary btn-sm" href="<?= $url('tarea') ?>">Ver todas</a>
            </div>
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead>
                  <tr>
                    <th scope="col">Tarea</th><th scope="col">Categoría</th><th scope="col">Prioridad</th>
                    <th scope="col">Estado</th><th scope="col">Vence</th><th scope="col" class="text-end">Acción</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($proximas)): ?>
                    <?php foreach ($proximas as $t): ?>
                      <tr>
                        <td><?= htmlspecialchars($t['titulo']) ?></td>
                        <td><?= htmlspecialchars($t['categoria']) ?></td>
                        <td><?= htmlspecialchars($t['prioridad']) ?></td>
                        <td><?= htmlspecialchars($t['estado']) ?></td>
                        <td><?= htmlspecialchars($t['fecha_vencimiento']) ?></td>
                        <td class="text-end"><a class="btn btn-light btn-sm" href="<?= $url('tarea', 'ver') ?>&id=<?= (int)$t['id_tarea'] ?>">Ver</a></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No hay tareas registradas</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </section>
        </div>
      </main>
