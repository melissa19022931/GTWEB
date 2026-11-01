<?php
/**
 * Archivo:     app/view/layout/footer.php
 * Descripción: Pie de página, cierre de contenedores y scripts (plantilla adminHMD).
 *              Si la vista se mostró con navbar, cierra admin-main y admin-shell.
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

  <script src="<?= ASSETS_URL ?>js/bootstrap.bundle.min.js"></script>
  <script src="<?= ASSETS_URL ?>js/main.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  
</body>
</html>
