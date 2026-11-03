<?php
/**
 * Archivo:     app/view/categoria/index.php
 * Descripción: Página de categorías. La tabla, el formulario y la eliminación
 *              se manejan por AJAX en assets/js/categorias.js.
 * Variables:   $token (token CSRF)
 */
$url = fn(string $c, string $a = 'index') => BASE_URL . "index.php?c=$c&a=$a";
?>
      <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4"
             id="categoriasApp"
             data-url-listar="<?= $url('categoria', 'listar') ?>"
             data-url-guardar="<?= $url('categoria', 'guardar') ?>"
             data-url-eliminar="<?= $url('categoria', 'eliminar') ?>"
             data-url-login="<?= $url('auth', 'login') ?>"
             data-token="<?= htmlspecialchars($token) ?>">

          <div class="page-heading">
            <div class="page-heading-copy">
              <span class="page-icon"><i class="bi bi-tags" aria-hidden="true"></i></span>
              <div>
                <p class="eyebrow mb-1">Administración</p>
                <h1 class="h3 mb-1">Categorías</h1>
                <p class="text-muted mb-0">Clasifica las tareas por tipo o área.</p>
              </div>
            </div>
            <div class="heading-actions">
              <button type="button" class="btn btn-primary btn-sm" id="btnNueva"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nueva categoría</button>
            </div>
          </div>

          <div id="mensajes" class="mt-3" aria-live="polite"></div>

          <section class="panel mt-3">
            <div class="table-responsive">
              <table class="table align-middle mb-0" id="tablaCategorias">
                <thead>
                  <tr><th scope="col">Nombre</th><th scope="col">Descripción</th><th scope="col" class="text-center">Tareas</th><th scope="col" class="text-end">Acciones</th></tr>
                </thead>
                <tbody>
                  <tr><td colspan="4" class="text-center text-muted py-4">Cargando…</td></tr>
                </tbody>
              </table>
            </div>
          </section>
        </div>
      </main>

      <!-- Modal: crear / editar -->
      <div class="modal fade" id="modalCategoria" tabindex="-1" aria-labelledby="tituloCategoria" aria-hidden="true">
        <div class="modal-dialog">
          <form class="modal-content" id="formCategoria" novalidate>
            <input type="hidden" id="catId" value="0">
            <div class="modal-header">
              <h2 class="modal-title h5" id="tituloCategoria">Nueva categoría</h2>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
              <div class="alert alert-danger d-none" id="errorCategoria" role="alert"></div>
              <div class="mb-3">
                <label class="form-label" for="catNombre">Nombre</label>
                <input class="form-control" id="catNombre" type="text" maxlength="60" required>
                <div class="invalid-feedback">El nombre es obligatorio (máximo 60 caracteres).</div>
              </div>
              <div class="mb-1">
                <label class="form-label" for="catDescripcion">Descripción (opcional)</label>
                <textarea class="form-control" id="catDescripcion" rows="3" maxlength="255"></textarea>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-primary" id="btnGuardar">Guardar</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Modal: eliminar -->
      <div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="tituloEliminar" aria-hidden="true">
        <div class="modal-dialog">
          <form class="modal-content" id="formEliminar">
            <input type="hidden" id="eliminarId" value="0">
            <div class="modal-header">
              <h2 class="modal-title h5" id="tituloEliminar">Eliminar categoría</h2>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
              <p>¿Seguro que deseas eliminar <strong id="eliminarNombre"></strong>?</p>
              <div id="bloqueReasignar" class="d-none">
                <p class="text-muted small">Tiene tareas asociadas. Elige la categoría a la que se pasarán.</p>
                <select class="form-select" id="eliminarDestino"></select>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
              <button type="submit" class="btn btn-danger" id="btnConfirmarEliminar">Eliminar</button>
            </div>
          </form>
        </div>
      </div>
