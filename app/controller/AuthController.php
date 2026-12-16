<?php
/**
 * Archivo:     app/controller/AuthController.php
 * Descripción: Login, logout, registro y cambio de contraseña.
 * Acciones:    login (GET/POST), registrar (GET/POST), logout, cambiarClave (GET/POST)
 */
require_once APP_PATH . '/controller/Controller.php';
require_once APP_PATH . '/model/Usuario.php';
require_once APP_PATH . '/model/Auditoria.php';
require_once APP_PATH . '/helper/Sesion.php';

class AuthController extends Controller
{
    private Usuario $modelo;

    public function __construct()
    {
        $this->modelo = new Usuario();
    }

    /** GET: muestra el formulario. POST: procesa el login. */
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $correo = trim($_POST['correo'] ?? '');
            $clave  = $_POST['contrasena'] ?? '';

            if ($correo === '' || $clave === '') {
                $this->vistaExterna('auth/login', [
                    'titulo' => 'Iniciar sesión',
                    'error'  => 'Debes completar todos los campos',
                    'correo' => $correo,
                ]);
                return;
            }

            $u = $this->modelo->porCorreo($correo);

            if (!$u || !password_verify($clave, $u['contrasena'])) {
                $this->vistaExterna('auth/login', [
                    'titulo' => 'Iniciar sesión',
                    'error'  => 'Correo o contraseña incorrectos',
                    'correo' => $correo,
                ]);
                return;
            }

            if ((int)$u['activo'] !== 1) {
                $this->vistaExterna('auth/login', [
                    'titulo' => 'Iniciar sesión',
                    'error'  => 'La cuenta está desactivada',
                    'correo' => $correo,
                ]);
                return;
            }

            Sesion::iniciar($u);
            Auditoria::registrar($u['id_usuario'], 'LOGIN', "Inició sesión ({$u['correo']})");
            $this->redirigir('home', 'index');
        }

        // GET
        if (Sesion::activa()) {
            $this->redirigir('home', 'index');
        }
        $this->vistaExterna('auth/login', ['titulo' => 'Iniciar sesión']);
    }

    /** GET: formulario. POST: crea cuenta. */
    public function registrar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $correo = trim($_POST['correo'] ?? '');
            $clave  = $_POST['contrasena'] ?? '';
            $clave2 = $_POST['contrasena2'] ?? '';
            $errores = [];

            if ($nombre === '' || mb_strlen($nombre) > 100) {
                $errores[] = 'El nombre es obligatorio (máx. 100 caracteres)';
            }
            if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                $errores[] = 'El correo no es válido';
            }
            if (strlen($clave) < 6) {
                $errores[] = 'La contraseña debe tener al menos 6 caracteres';
            }
            if ($clave !== $clave2) {
                $errores[] = 'Las contraseñas no coinciden';
            }

            if ($errores) {
                $this->vistaExterna('auth/register', [
                    'titulo'  => 'Registrarse',
                    'errores' => $errores,
                    'datos'   => ['nombre' => $nombre, 'correo' => $correo],
                ]);
                return;
            }

            $hash = password_hash($clave, PASSWORD_BCRYPT);
            $r = $this->modelo->crear($nombre, $correo, $hash);

            if ($r['resultado'] === 'DUPLICADO') {
                $this->vistaExterna('auth/register', [
                    'titulo'  => 'Registrarse',
                    'errores' => ['Ya existe una cuenta con ese correo'],
                    'datos'   => ['nombre' => $nombre, 'correo' => $correo],
                ]);
                return;
            }

            Sesion::flash('success', 'Cuenta creada. Inicia sesión.');
            $this->redirigir('auth', 'login');
        }

        $this->vistaExterna('auth/register', ['titulo' => 'Registrarse']);
    }

    /** Cierra sesión. */
    public function logout(): void
    {
        if (Sesion::activa()) {
            Auditoria::registrar(Sesion::id(), 'LOGOUT', 'Cerró sesión');
        }
        Sesion::cerrar();
        $this->redirigir('auth', 'login');
    }

    /** GET: formulario. POST: cambia contraseña (usuario logueado). */
    public function cambiarClave(): void
    {
        Sesion::requerirLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $actual = $_POST['actual'] ?? '';
            $nueva  = $_POST['nueva'] ?? '';
            $nueva2 = $_POST['confirmar'] ?? '';

            $errores = [];
            if (strlen($nueva) < 6) {
                $errores[] = 'La nueva contraseña debe tener al menos 6 caracteres';
            }
            if ($nueva !== $nueva2) {
                $errores[] = 'Las contraseñas nuevas no coinciden';
            }
            if ($errores) {
                $this->vistaInterna('auth/change-password', [
                    'titulo'  => 'Cambiar contraseña',
                    'errores' => $errores,
                ]);
                return;
            }

            $hash = password_hash($nueva, PASSWORD_BCRYPT);
            $r = $this->modelo->cambiarClave(Sesion::id(), $actual, $hash);

            $mapa = [
                'OK'               => ['success', 'Contraseña actualizada'],
                'CLAVE_INCORRECTA' => ['danger',  'La contraseña actual no es correcta'],
                'NO_EXISTE'        => ['danger',  'Usuario no encontrado'],
            ];
            [$tipo, $msg] = $mapa[$r['resultado']] ?? ['danger', 'No se pudo cambiar'];
            Sesion::flash($tipo, $msg);

            if ($r['resultado'] === 'OK') {
                Auditoria::registrar(Sesion::id(), 'CAMBIAR_CLAVE', 'Cambió su contraseña');
                $this->redirigir('home', 'index');
            }
            $this->redirigir('auth', 'cambiarClave');
        }

        $this->vistaInterna('auth/change-password', ['titulo' => 'Cambiar contraseña']);
    }

    /** GET: formulario. POST: solicita enlace (simulado). */
    public function recuperar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $correo = trim($_POST['correo'] ?? '');
            // TODO RF-05: generar token en recuperacion_contrasena y enviar correo SMTP
            Sesion::flash('info', 'Si el correo existe, recibirás un enlace de recuperación.');
            $this->redirigir('auth', 'login');
        }
        $this->vistaExterna('auth/forgot-password', ['titulo' => 'Recuperar contraseña']);
    }
}