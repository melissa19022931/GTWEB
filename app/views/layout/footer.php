<?php
/**
 * Archivo:     app/view/layout/footer.php
 * Descripción: Pie de página, cierre de contenedores y scripts externos.
 * Variables:   $conNavbar (la define Controller::vista), $scripts (opcional):
 *              lista de archivos de assets/js que necesita la página, ej: ['categorias.js']
 */
?>
<?php if ($conNavbar ?? true): ?>
    <footer class="admin-footer">
      <div class="container-fluid px-3 px-lg-4">
        <span>Gestor de Tareas WEB &copy; <?= date('Y') ?> &middot; Universidad Fidélitas
          <br>Plantilla adminHMD de
          <a target="_blank" rel="noopener" class="fw-bold text-success" href="https://github.com/HasanMahmudDev">Md. Hasan Mahmud</a>,
          distribuida por <a target="_blank" rel="noopener" class="fw-bold text-success" href="https://themewagon.com">ThemeWagon</a>
        </span>
      </div>
    </footer>
  </div><!-- /.admin-main -->
</div><!-- /.admin-shell -->
<?php endif; ?>

  <!-- Scripts externos: jQuery, Bootstrap, JS común y JS propio de cada página -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="<?= ASSETS_URL ?>js/bootstrap.bundle.min.js"></script>
  <script src="<?= ASSETS_URL ?>js/main.js"></script>
<?php foreach (($scripts ?? []) as $js): ?>
  <script src="<?= ASSETS_URL ?>js/<?= htmlspecialchars($js) ?>?v=<?= filemtime(ROOT_PATH . '/assets/js/' . $js) ?>"></script>
<?php endforeach; ?>
</body>
</html>
