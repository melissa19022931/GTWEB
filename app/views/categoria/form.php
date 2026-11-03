<?php
/**
 * Archivo:     app/view/categoria/form.php
 * Descripción: Formulario para crear o editar una categoría.
 * Variables:   $modo ('crear'|'editar'), $categoria, $error
 */
$url   = fn(string $c, string $a = 'index') => BASE_URL . "index.php?c=$c&a=$a";
$token = Sesion::token();
$accion = $modo === 'editar'
    ? $url('categoria', 'editar') . '&id=' . (int)$categoria['id_categoria']
    : $url('categoria', 'crear');
?>
      <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">
          <div class="page-heading">
            <div class="page-heading-copy">
              <span class="page-icon"><i class="bi bi-tags" aria-hidden="true"></i></span>
              <div>
                <p class="eyebrow mb-1">Categorías</p>
                <h1 class="h3 mb-1"><?= $modo === 'editar' ? 'Editar categoría' : 'Nueva categoría' ?></h1>
              </div>
            </div>
          </div>

          <section class="panel mt-3">
            <?php if (!empty($error)): ?>
              <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form class="needs-validation" method="post" action="<?= $accion ?>" novalidate>
              <input type="hidden" name="token" value="<?= $token ?>">

              <div class="mb-3">
                <label class="form-label" for="catNombre">Nombre</label>
                <input class="form-control" id="catNombre" name="nombre" type="text" maxlength="60"
                       value="<?= htmlspecialchars($categoria['nombre']) ?>" required>
                <div class="invalid-feedback">El nombre es obligatorio (máximo 60 caracteres).</div>
              </div>

              <div class="mb-4">
                <label class="form-label" for="catDescripcion">Descripción (opcional)</label>
                <textarea class="form-control" id="catDescripcion" name="descripcion" rows="3" maxlength="255"><?= htmlspecialchars($categoria['descripcion'] ?? '') ?></textarea>
              </div>

              <button class="btn btn-primary" type="submit"><i class="bi bi-check2" aria-hidden="true"></i> Guardar</button>
              <a class="btn btn-light" href="<?= $url('categoria') ?>">Cancelar</a>
            </form>
          </section>
        </div>
      </main>
