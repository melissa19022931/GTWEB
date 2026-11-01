<?php
session_start();

// Procesar el formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre   = $_POST['nombre'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if ($password === $confirm) {
        // Aquí deberías guardar en base de datos
        // Ejemplo simple: guardar en sesión
        $_SESSION['usuario'] = $email;
        header("Location: index.php"); // redirige al dashboard
        exit();
    } else {
        $error = "Las contraseñas no coinciden";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="adminHMD authentication page">
  <title>Register | adminHMD</title>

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
      <a class="auth-brand" href="index.html"><span class="brand-icon"><i class="bi bi-grid-1x2-fill" aria-hidden="true"></i></span><span><strong>Gestor de Tareas</strong><small>Crea tu cuenta de gestor de tareas.</small></span></a>
      <div class="auth-visual"><img src="../assets/images/png/dasher-ui-bootstrap-5.jpg" alt="adminHMD dashboard interface"></div>
      <form id="registerForm" class="needs-validation" method="post" novalidate>
        <div class="mb-4">
          <p class="eyebrow mb-1">Access seguro</p>
          <h1 class="h3 mb-1">Crear cuenta</h1>
          <p class="text-muted mb-0">Crea tu cuenta de gestor de tareas</p>
        </div>
        <div class="mb-3"><label class="form-label" for="registerName">Nombre completo</label><input class="form-control" id="registerName" name="nombre" type="text" required><div class="invalid-feedback">Nombre completo es requerido.</div></div>
        <div class="mb-3"><label class="form-label" for="registerEmail">Dirección de email</label><input class="form-control" id="registerEmail" name="email" type="email" required><div class="invalid-feedback">Ingresa un email válido.</div></div>
        <div class="mb-3"><label class="form-label" for="registerPassword">Contraseña</label><input class="form-control" id="registerPassword" name="password" type="password" minlength="6" required><div class="invalid-feedback">La contraseña debe tener al menos 6 caracteres.</div></div>
        <div class="mb-3">
          <label class="form-label" for="confirmPassword">
              Confirmar contraseña
          </label>
          <input class="form-control"
                id="confirmPassword"
                name="confirm"
                type="password"
                minlength="6"
                required>
          <div class="invalid-feedback">
              Debe confirmar la contraseña.
          </div>
        </div>
        <div class="form-check mb-4"><input class="form-check-input" type="checkbox" id="terms" required><label class="form-check-label" for="terms">Acepto los términos y condiciones</label><div class="invalid-feedback">Debes aceptar los términos y condiciones.</div></div>
        <button class="btn btn-primary w-100" type="submit"><i class="bi bi-person-plus" aria-hidden="true"></i> Crea una cuenta</button>
      </form>
      
      <div class="auth-footer">Ya tienes una cuenta? <a href="login.html">Inicia sesión</a></div>
    </section>
  </main>

  <script src="../assets/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/main.js"></script>
  <script src="../assets/js/validaciones.js"></script>
</body>
</html>
