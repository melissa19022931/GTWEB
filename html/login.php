<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="adminHMD authentication page">
  <title>Login | adminHMD</title>

  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">

  
</head>

<body class="auth-body">

  <button class="icon-button theme-toggle auth-theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme" title="Switch color theme">
    <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
  </button>

  <main class="auth-page">

    <section class="auth-card">

      <a class="auth-brand" href="index.html"><span class="brand-icon"><i class="bi bi-grid-1x2-fill" aria-hidden="true"></i></span><span><strong>Gestor de Tareas</strong><small>Inicia sesión en tu espacio de administración.</small></span></a>
      
      <div class="auth-visual"><img src="../assets/images/png/dasher-ui-bootstrap-5.jpg" alt="adminHMD dashboard interface"></div>
      
      <form id="loginForm" class="needs-validation" action="index.php" method="post" novalidate>
        
      <div class="mb-4">
          <p class="eyebrow mb-1">Accesso seguro</p>
          <h1 class="h3 mb-1">Iniciar sesión</h1>
          <p class="text-muted mb-0">Inicia sesión en tu espacio de administración.</p>

        </div>

        <div class="mb-3"><label class="form-label" for="loginEmail">Dirección de email</label><input class="form-control" id="loginEmail" type="email" required><div class="invalid-feedback">Ingresa un email válido.</div></div>
        
        <div class="mb-3">
          <div class="d-flex justify-content-between">
            <label class="form-label" for="loginPassword">Contraseña</label>
            <a class="small fw-semibold" href="recover.php">¿Olvidaste tu contraseña?</a>
          </div>
          <input class="form-control" id="loginPassword" type="password" minlength="6" required>
          <div class="invalid-feedback">La contraseña debe tener al menos 6 caracteres.</div>
        
          <div class="form-check mt-2">

            <input class="form-check-input"
                  type="checkbox"
                  id="showPassword">

            <label class="form-check-label" for="showPassword">
                Mostrar contraseña
            </label>

          </div>

        </div>
        
        <div class="form-check mb-4"><input class="form-check-input" type="checkbox" id="rememberMe"><label class="form-check-label" for="rememberMe">Recordarme</label></div>
        <button class="btn btn-primary w-100" type="submit"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Iniciar sesión</button>

      </form>
      
      <div class="auth-footer">
        ¿Nuevo aquí? <a href="register.php">Crea una cuenta</a>
      </div>

    </section>

  </main>

  <script src="../assets/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/main.js"></script>
  <script src="../assets/js/validaciones.js"></script>
</body>
</html>
