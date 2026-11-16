<?php

require_once APP_PATH . '/controller/Controller.php';
require_once APP_PATH . '/model/Usuario.php';
require_once APP_PATH . '/helper/Sesion.php';
require_once APP_PATH . '/model/Auditoria.php';
require_once APP_PATH . '/helper/Correo.php';

class AuthController extends Controller
{
    private Usuario $usuario;

    public function __construct()
    {
        $this->usuario = new Usuario();
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $correo = trim($_POST['correo'] ?? '');
            $contrasena = $_POST['contrasena'] ?? '';

            if ($correo === '' || $contrasena === '') {
                $this->vistaExterna('auth/login', [
                    'titulo' => 'Iniciar sesión',
                    'error' => 'Debe completar todos los campos',
                    'correo' => $correo
                ]);
                return;
            }

            $usuario = $this->usuario->porCorreo($correo);

            if (!$usuario || !password_verify($contrasena, $usuario['contrasena'])) {
                $this->vistaExterna('auth/login', [
                    'titulo' => 'Iniciar sesión',
                    'error' => 'Correo o contraseña incorrectos',
                    'correo' => $correo
                ]);
                return;
            }

            if ($usuario['activo'] != 1) {
                $this->vistaExterna('auth/login', [
                    'titulo' => 'Iniciar sesión',
                    'error' => 'La cuenta se encuentra inactiva',
                    'correo' => $correo
                ]);
                return;
            }

            Sesion::iniciar($usuario);

            Auditoria::registrar(
                $usuario['id_usuario'],
                'LOGIN',
                'Inicio de sesión'
            );

            $this->redirigir('home', 'index');
        }

        $this->vistaExterna('auth/login', [
            'titulo' => 'Iniciar sesión'
        ]);
    }

    public function registrar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nombre = trim($_POST['nombre'] ?? '');
            $correo = trim($_POST['correo'] ?? '');
            $contrasena = $_POST['contrasena'] ?? '';
            $confirmar = $_POST['confirmar'] ?? '';

            if ($nombre === '' || $correo === '' || $contrasena === '') {
                $this->vistaExterna('auth/register', [
                    'titulo' => 'Registrarse',
                    'error' => 'Debe completar todos los campos'
                ]);
                return;
            }

            if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                $this->vistaExterna('auth/register', [
                    'titulo' => 'Registrarse',
                    'error' => 'El correo electrónico no es válido'
                ]);
                return;
            }

            if (strlen($contrasena) < 6) {
                $this->vistaExterna('auth/register', [
                    'titulo' => 'Registrarse',
                    'error' => 'La contraseña debe tener al menos 6 caracteres'
                ]);
                return;
            }

            if ($contrasena !== $confirmar) {
                $this->vistaExterna('auth/register', [
                    'titulo' => 'Registrarse',
                    'error' => 'Las contraseñas no coinciden'
                ]);
                return;
            }

            $hash = password_hash($contrasena, PASSWORD_BCRYPT);

            $resultado = $this->usuario->crear(
                $nombre,
                $correo,
                $hash
            );

            if ($resultado['resultado'] === 'DUPLICADO') {
                $this->vistaExterna('auth/register', [
                    'titulo' => 'Registrarse',
                    'error' => 'Ya existe un usuario con ese correo'
                ]);
                return;
            }

            Sesion::flash(
                'success',
                'Usuario registrado correctamente'
            );

            $this->redirigir('auth', 'login');
        }

        $this->vistaExterna('auth/register', [
            'titulo' => 'Registrarse'
        ]);
    }

    public function logout(): void
    {
        if (Sesion::activa()) {
            Auditoria::registrar(
                Sesion::id(),
                'LOGOUT',
                'Cierre de sesión'
            );
        }

        Sesion::cerrar();

        $this->redirigir('auth', 'login');
    }

    public function cambiarClave(): void
    {
        Sesion::requerirLogin();

        $error = null;
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $actual = $_POST['actual'] ?? '';
            $nueva = $_POST['nueva'] ?? '';
            $confirmar = $_POST['confirmar'] ?? '';

            if ($actual === '' || $nueva === '' || $confirmar === '') {
                $error = 'Debe completar todos los campos';
            }
            elseif (strlen($nueva) < 6) {
                $error = 'La nueva contraseña debe tener al menos 6 caracteres';
            }
            elseif ($nueva !== $confirmar) {
                $error = 'Las contraseñas no coinciden';
            }
            else {

                $usuario = $this->usuario->porId(Sesion::id());

                if (!$usuario || !password_verify($actual, $usuario['contrasena'])) {
                    $error = 'La contraseña actual es incorrecta';
                }
                else {

                    $hash = password_hash($nueva, PASSWORD_BCRYPT);

                    $resultado = $this->usuario->actualizarClave(
                        Sesion::id(),
                        $hash
                    );

                    if (($resultado['resultado'] ?? '') === 'OK') {

                        Auditoria::registrar(
                            Sesion::id(),
                            'CAMBIO_CLAVE',
                            'Cambio de contraseña'
                        );

                        $success = 'Contraseña actualizada correctamente';
                    }
                    else {
                        $error = 'No se pudo actualizar la contraseña';
                    }
                }
            }
        }

        $this->vistaInterna('auth/change-password', [
            'titulo' => 'Cambiar contraseña',
            'error' => $error,
            'success' => $success
        ]);
    }

    public function recuperar(): void
    {
        $error = null;
        $success = null;
        $codigo = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $correo = trim($_POST['correo'] ?? '');

            if ($correo === '') {
                $error = 'Debe ingresar su correo electrónico';
            }
            else {

                $usuario = $this->usuario->porCorreo($correo);

                if (!$usuario) {
                    $error = 'No existe un usuario con ese correo';
                }
                else {

                    $codigo = '';

                    $caracteres = 'ABCDEFGHJKLMNPQRSTUVWXYZ123456789';

                    for ($i = 0; $i < 6; $i++) {
                        $codigo .= $caracteres[
                            random_int(0, strlen($caracteres) - 1)
                        ];
                    }

                    $resultado = $this->usuario->crearRecuperacion(
                        $usuario['id_usuario'],
                        $codigo
                    );

                    if (($resultado['resultado'] ?? '') === 'OK') {

                        $plantilla = file_get_contents(
                            APP_PATH . '/views/template/RecuperarAcceso.html'
                        );

                        $contenido = str_replace(
                            ['{{NOMBRE}}', '{{CODIGO}}'],
                            [$usuario['nombre'], $codigo],
                            $plantilla
                        );

                        $enviado = EnviarCorreoElectronico(
                            'Recuperación de acceso',
                            $contenido,
                            $usuario['correo']
                        );

                        if ($enviado) {
                            $success = 'Se envió el código de recuperación al correo electrónico';
                        }
                        else {
                            $error = 'No se pudo enviar el correo electrónico';
                        }
                    }
                }
            }
        }

        $this->vistaExterna('auth/forgot-password', [
            'titulo' => 'Recuperar contraseña',
            'error' => $error,
            'success' => $success,
            'codigo' => $codigo
        ]);
    }


    public function restablecer(): void
    {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $correo = trim($_POST['correo'] ?? '');
            $codigo = trim($_POST['codigo'] ?? '');
            $nueva = $_POST['nueva'] ?? '';
            $confirmar = $_POST['confirmar'] ?? '';

            if (
                $correo === '' ||
                $codigo === '' ||
                $nueva === '' ||
                $confirmar === ''
            ) {
                $error = 'Debe completar todos los campos';
            }
            elseif (strlen($nueva) < 6) {
                $error = 'La contraseña debe tener al menos 6 caracteres';
            }
            elseif ($nueva !== $confirmar) {
                $error = 'Las contraseñas no coinciden';
            }
            else {

                $recuperacion = $this->usuario->validarRecuperacion(
                    $correo,
                    $codigo
                );

                if (!$recuperacion) {
                    $error = 'El código es incorrecto o ha expirado';
                }
                else {

                    $hash = password_hash(
                        $nueva,
                        PASSWORD_BCRYPT
                    );

                    $resultado = $this->usuario->actualizarClave(
                        $recuperacion['id_usuario'],
                        $hash
                    );

                    if (($resultado['resultado'] ?? '') === 'OK') {

                        $this->usuario->utilizarRecuperacion(
                            $recuperacion['id_recuperacion']
                        );

                        Auditoria::registrar(
                            $recuperacion['id_usuario'],
                            'RECUPERAR_CLAVE',
                            'Recuperación de contraseña'
                        );

                        Sesion::flash(
                            'success',
                            'Contraseña restablecida correctamente'
                        );

                        $this->redirigir('auth', 'login');
                    }
                }
            }
        }

        $this->vistaExterna('auth/recover', [
            'titulo' => 'Restablecer contraseña',
            'error' => $error
        ]);
    }
}