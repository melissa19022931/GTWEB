<?php
/**
 * Archivo:     app/view/calendario/index.php
 * Descripción: Calendario mensual (RF-17). La cuadrícula se dibuja con assets/js/calendario.js.
 */
$url = fn(string $c, string $a = 'index') => BASE_URL . "index.php?c=$c&a=$a";
?>
      <style>
        #calGrid { table-layout: fixed; }
        #calGrid th { text-align: center; font-weight: 600; }
        #calGrid td { height: 120px; vertical-align: top; padding: .35rem; }
        #calGrid .cal-dia { font-size: .8rem; font-weight: 600; }
        #calGrid .cal-fuera { opacity: .5; }
        #calGrid .cal-hoy { outline: 2px solid var(--bs-primary, #0d6efd); outline-offset: -2px; }
        #calGrid .cal-eventos { max-height: 86px; overflow-y: auto; }
        #calGrid .cal-evento { display: block; margin-top: 2px; padding: 2px 6px; font-size: .72rem;
                               white-space: nowrap; overflow: hidden; text-overflow: ellipsis; text-align: left; }
      </style>

      <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4"
             id="calendarioApp"
             data-url-eventos="<?= $url('calendario', 'eventos') ?>"
             data-url-tareas="<?= $url('tarea', 'index') ?>"
             data-url-login="<?= $url('auth', 'login') ?>">

          <div class="page-heading">
            <div class="page-heading-copy">
              <span class="page-icon"><i class="bi bi-calendar3" aria-hidden="true"></i></span>
              <div>
                <p class="eyebrow mb-1">Planificación</p>
                <h1 class="h3 mb-1">Calendario</h1>
                <p class="text-muted mb-0">Fechas límite de tus tareas y tus recordatorios.</p>
              </div>
            </div>
            <div class="heading-actions">
              <button type="button" class="btn btn-outline-secondary btn-sm" id="calAnterior" aria-label="Mes anterior"><i class="bi bi-chevron-left" aria-hidden="true"></i></button>
              <button type="button" class="btn btn-light btn-sm" id="calHoy">Hoy</button>
              <button type="button" class="btn btn-outline-secondary btn-sm" id="calSiguiente" aria-label="Mes siguiente"><i class="bi bi-chevron-right" aria-hidden="true"></i></button>
            </div>
          </div>

          <div id="mensajes" class="mt-3" aria-live="polite"></div>

          <section class="panel mt-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
              <h2 class="h5 mb-0" id="calTitulo" aria-live="polite"></h2>
              <div class="small">
                <span class="badge text-bg-primary">Tarea</span>
                <span class="badge text-bg-danger">Vencida</span>
                <span class="badge text-bg-success">Completada</span>
                <span class="badge text-bg-info">Recordatorio</span>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table table-bordered mb-0" id="calGrid">
                <thead>
                  <tr><th scope="col">Lun</th><th scope="col">Mar</th><th scope="col">Mié</th><th scope="col">Jue</th><th scope="col">Vie</th><th scope="col">Sáb</th><th scope="col">Dom</th></tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </section>
        </div>
      </main>
