<?php
/**
 * Archivo:     app/view/tarea/index.php
 * Descripción: Página de tareas (RF-12). Tabla, filtros, formulario, colaboradores y
 *              recordatorios se manejan por AJAX en assets/js/tareas.js.
 * Variables:   $token (CSRF), $categorias (lista), $idInicial (tarea a resaltar, 0 = ninguna)
 */
$url = fn(string $c, string $a = 'index') => BASE_URL . "index.php?c=$c&a=$a";
$h   = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
?>
      <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4"
             id="tareasApp"
             data-url-listar="<?= $url('tarea', 'listar') ?>"
             data-url-guardar="<?= $url('tarea', 'guardar') ?>"
             data-url-estado="<?= $url('tarea', 'cambiarEstado') ?>"
             data-url-eliminar="<?= $url('tarea', 'eliminar') ?>"
             data-url-colaboradores="<?= $url('tarea', 'colaboradores') ?>"
             data-url-asignar="<?= $url('tarea', 'asignar') ?>"
             data-url-quitar="<?= $url('tarea', 'quitarAsignacion') ?>"
             data-url-rec-listar="<?= $url('recordatorio', 'listar') ?>"
             data-url-rec-crear="<?= $url('recordatorio', 'crear') ?>"
             data-url-rec-eliminar="<?= $url('recordatorio', 'eliminar') ?>"
             data-url-login="<?= $url('auth', 'login') ?>"
             data-user-id="<?= Sesion::id() ?>"
             data-id-inicial="<?= (int)$idInicial ?>"
             data-token="<?= $h($token) ?>">

          <div class="page-heading">
            <div class="page-heading-copy">
              <span class="page-icon"><i class="bi bi-list-check" aria-hidden="true"></i></span>
              <div>
                <p class="eyebrow mb-1">Tareas</p>
                <h1 class="h3 mb-1">Mis tareas</h1>
                <p class="text-muted mb-0">Crea, filtra y da seguimiento a tus tareas y a las que te asignaron.</p>
              </div>
            </div>
            <div class="heading-actions">
              <button type="button" class="btn btn-primary btn-sm" id="btnNueva"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nueva tarea</button>
            </div>
          </div>

          <div id="mensajes" class="mt-3" aria-live="polite"></div>

          <!-- Filtros (RF-08 / RF-15): se aplican por AJAX al escribir o cambiar -->
          <section class="panel mt-3">
            <form id="filtros" class="row g-2 align-items-end" onsubmit="return false;">
              <div class="col-12 col-lg-4">
                <label class="form-label small mb-1" for="fQ">Buscar</label>
                <input class="form-control" id="fQ" type="search" maxlength="100" placeholder="Título o descripción">
              </div>
              <div class="col-6 col-lg-2">
                <label class="form-label small mb-1" for="fCategoria">Categoría</label>
                <select class="form-select" id="fCategoria">
                  <option value="">Todas</option>
                  <?php foreach ($categorias as $c): ?>
                    <option value="<?= (int)$c['id_categoria'] ?>"><?= $h($c['nombre']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-6 col-lg-2">
                <label class="form-label small mb-1" for="fEstado">Estado</label>
                <select class="form-select" id="fEstado">
                  <option value="">Todos</option>
                  <option>Pendiente</option>
                  <option>En progreso</option>
                  <option>Completada</option>
                </select>
              </div>
              <div class="col-6 col-lg-2">
                <label class="form-label small mb-1" for="fPrioridad">Prioridad</label>
                <select class="form-select" id="fPrioridad">
                  <option value="">Todas</option>
                  <option>Alta</option>
                  <option>Media</option>
                  <option>Baja</option>
                </select>
              </div>
              <div class="col-6 col-lg-2">
                <label class="form-label small mb-1" for="fAlcance">Mostrar</label>
                <select class="form-select" id="fAlcance">
                  <option value="todas">Todas</option>
                  <option value="propias">Creadas por mí</option>
                  <option value="asignadas">Asignadas a mí</option>
                </select>
              </div>
              <div class="col-6 col-lg-3">
                <label class="form-label small mb-1" for="fDesde">Vence desde</label>
                <input class="form-control" id="fDesde" type="date">
              </div>
              <div class="col-6 col-lg-3">
                <label class="form-label small mb-1" for="fHasta">Vence hasta</label>
                <input class="form-control" id="fHasta" type="date">
              </div>
              <div class="col-12 col-lg-6 d-flex justify-content-between align-items-center">
                <span class="text-muted small" id="contador" aria-live="polite"></span>
                <button type="button" class="btn btn-light btn-sm" id="btnLimpiar"><i class="bi bi-x-circle" aria-hidden="true"></i> Limpiar filtros</button>
              </div>
            </form>
          </section>

          <section class="panel mt-3">
            <div class="table-responsive">
              <table class="table align-middle mb-0" id="tablaTareas">
                <thead>
                  <tr>
                    <th scope="col">Tarea</th>
                    <th scope="col">Categoría</th>
                    <th scope="col">Prioridad</th>
                    <th scope="col">Estado</th>
                    <th scope="col">Vence</th>
                    <th scope="col" class="text-center">Colab.</th>
                    <th scope="col" class="text-end">Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <tr><td colspan="7" class="text-center text-muted py-4">Cargando…</td></tr>
                </tbody>
              </table>
            </div>
          </section>
        </div>
      </main>

      <!-- Modal: crear / editar tarea -->
      <div class="modal fade" id="modalTarea" tabindex="-1" aria-labelledby="tituloTarea" aria-hidden="true">
        <div class="modal-dialog">
          <form class="modal-content" id="formTarea" novalidate>
            <input type="hidden" id="tId" value="0">
            <div class="modal-header">
              <h2 class="modal-title h5" id="tituloTarea">Nueva tarea</h2>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
              <div class="alert alert-danger d-none" id="errorTarea" role="alert"></div>
              <div class="mb-3">
                <label class="form-label" for="tTitulo">Título</label>
                <input class="form-control" id="tTitulo" type="text" maxlength="150" required>
                <div class="invalid-feedback">El título es obligatorio (máximo 150 caracteres).</div>
              </div>
              <div class="mb-3">
                <label class="form-label" for="tDescripcion">Descripción (opcional)</label>
                <textarea class="form-control" id="tDescripcion" rows="3" maxlength="1000"></textarea>
              </div>
              <div class="row g-3">
                <div class="col-sm-6">
                  <label class="form-label" for="tCategoria">Categoría</label>
                  <select class="form-select" id="tCategoria" required>
                    <?php foreach ($categorias as $c): ?>
                      <option value="<?= (int)$c['id_categoria'] ?>"><?= $h($c['nombre']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="tPrioridad">Prioridad</label>
                  <select class="form-select" id="tPrioridad">
                    <option>Baja</option>
                    <option selected>Media</option>
                    <option>Alta</option>
                  </select>
                </div>
                <div class="col-12">
                  <label class="form-label" for="tFecha">Fecha límite (opcional)</label>
                  <input class="form-control" id="tFecha" type="datetime-local">
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary" id="btnGuardar">Guardar</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Modal: eliminar tarea -->
      <div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="tituloEliminar" aria-hidden="true">
        <div class="modal-dialog">
          <form class="modal-content" id="formEliminar">
            <input type="hidden" id="eliminarId" value="0">
            <div class="modal-header">
              <h2 class="modal-title h5" id="tituloEliminar">Eliminar tarea</h2>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
              <p class="mb-1">¿Seguro que deseas eliminar <strong id="eliminarNombre"></strong>?</p>
              <p class="text-muted small mb-0">También se eliminarán sus recordatorios y asignaciones. Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-danger" id="btnConfirmarEliminar">Eliminar</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Modal: colaboradores (RF-09 / RF-16) -->
      <div class="modal fade" id="modalColab" tabindex="-1" aria-labelledby="tituloColab" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h2 class="modal-title h5" id="tituloColab">Colaboradores</h2>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
              <div class="alert d-none" id="msgColab" role="alert"></div>
              <ul class="list-group mb-3" id="listaColab"></ul>
              <div id="bloqueAsignar" class="d-none">
                <label class="form-label" for="colabUsuario">Agregar colaborador</label>
                <div class="input-group">
                  <select class="form-select" id="colabUsuario"></select>
                  <button type="button" class="btn btn-primary" id="btnAsignar">Agregar</button>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal: recordatorios (RF-06) -->
      <div class="modal fade" id="modalRec" tabindex="-1" aria-labelledby="tituloRec" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h2 class="modal-title h5" id="tituloRec">Recordatorios</h2>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
              <div class="alert d-none" id="msgRec" role="alert"></div>
              <ul class="list-group mb-3" id="listaRec"></ul>
              <form id="formRec" novalidate>
                <label class="form-label" for="recFecha">Nuevo recordatorio</label>
                <div class="row g-2">
                  <div class="col-sm-5">
                    <input class="form-control" id="recFecha" type="datetime-local" required aria-label="Fecha y hora">
                  </div>
                  <div class="col-sm-5">
                    <input class="form-control" id="recMensaje" type="text" maxlength="255" placeholder="Mensaje (opcional)" aria-label="Mensaje">
                  </div>
                  <div class="col-sm-2 d-grid">
                    <button type="submit" class="btn btn-primary" id="btnAgregarRec">Agregar</button>
                  </div>
                </div>
                <div class="form-text">Los recordatorios son personales y aparecen en la campana y en el calendario.</div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
            </div>
          </div>
        </div>
      </div>
