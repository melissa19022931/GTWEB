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

    /** GET: formulario. POST: genera y envía el código de recuperación. */
    public function recuperar(): void
    {
        $datos = ['titulo' => 'Recuperar contraseña'];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $correo = trim((string) ($_POST['correo'] ?? ''));
            if (!Sesion::tokenValido(is_string($_POST['csrf'] ?? null) ? $_POST['csrf'] : null)) {
                $datos['error'] = 'Solicitud no válida. Intenta nuevamente.';
            } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($correo) > 120) {
                $datos['error'] = 'Ingresa un correo válido.';
            } else {
                try {
                    $u = $this->modelo->porCorreo($correo);
                    if ($u && (int) $u['activo'] === 1) {
                        require_once APP_PATH . '/helper/Correo.php';
                        $codigo = (string) random_int(100000, 999999);
                        $hash = password_hash($codigo, PASSWORD_BCRYPT);
                        $r = $this->modelo->crearRecuperacion((int) $u['id_usuario'], $hash);
                        if (($r['resultado'] ?? '') === 'OK') {
                            $enviado = EnviarCorreoElectronico(
                                'Recuperación de contraseña',
                                '<p>Tu código de recuperación es: <strong>' . $codigo . '</strong>.</p>' .
                                '<p>Vence en 15 minutos. Si no solicitaste el cambio, ignora este correo.</p>',
                                $u['correo'],
                                true
                            );
                            if (!$enviado) {
                                error_log('GTWEB: no se pudo enviar el código de recuperación.');
                            }
                        }
                    }
                } catch (Throwable $e) {
                    error_log('GTWEB: error al solicitar recuperación: ' . $e->getMessage());
                }
                // No se revela si el correo pertenece a una cuenta.
                $datos['success'] = 'Si el correo corresponde a una cuenta activa, recibirás un código. Revisa tu bandeja de entrada y spam.';
                $_SESSION['correo_recuperacion'] = $correo;
            }
        }
        $this->vistaExterna('auth/forgot-password', $datos);
    }

    /** GET: formulario. POST: valida el código y restablece la contraseña. */
    public function restablecer(): void
    {
        $datos = [
            'titulo' => 'Restablecer contraseña',
            'correo' => $_SESSION['correo_recuperacion'] ?? '',
        ];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $correo = trim((string) ($_POST['correo'] ?? ''));
            $codigo = trim((string) ($_POST['codigo'] ?? ''));
            $nueva = (string) ($_POST['nueva'] ?? '');
            $confirmar = (string) ($_POST['confirmar'] ?? '');
            $datos['correo'] = $correo;

            if (!Sesion::tokenValido(is_string($_POST['csrf'] ?? null) ? $_POST['csrf'] : null)) {
                $datos['error'] = 'Solicitud no válida. Intenta nuevamente.';
            } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($correo) > 120) {
                $datos['error'] = 'Ingresa un correo válido.';
            } elseif (!preg_match('/^[0-9]{6}$/D', $codigo)) {
                $datos['error'] = 'Ingresa un código de seis dígitos.';
            } elseif (strlen($nueva) < 6 || strlen($nueva) > 72 || strpos($nueva, "\0") !== false) {
                $datos['error'] = 'La contraseña debe tener entre 6 y 72 bytes y no contener caracteres nulos.';
            } elseif ($nueva !== $confirmar) {
                $datos['error'] = 'Las contraseñas no coinciden.';
            } else {
                try {
                    $r = $this->modelo->validarRecuperacion($correo);
                    if (($r['resultado'] ?? '') === 'OK' && password_verify($codigo, $r['token'])) {
                        $hash = password_hash($nueva, PASSWORD_BCRYPT);
                        $resultado = $this->modelo->utilizarRecuperacion(
                            (int) $r['id_usuario'], (int) $r['id_recuperacion'], $hash
                        );
                        if (($resultado['resultado'] ?? '') === 'OK') {
                            unset($_SESSION['correo_recuperacion']);
                            Sesion::flash('success', 'Contraseña actualizada. Inicia sesión.');
                            $this->redirigir('auth', 'login');
                        }
                    }
                    $datos['error'] = 'Código incorrecto, vencido o utilizado. Solicita otro si es necesario.';
                } catch (Throwable $e) {
                    error_log('GTWEB: error al restablecer contraseña: ' . $e->getMessage());
                    $datos['error'] = 'No se pudo restablecer la contraseña. Intenta nuevamente.';
                }
            }
        }
        $this->vistaExterna('auth/recover', $datos);
    }
}