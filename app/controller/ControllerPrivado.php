<?php
/**
 * Archivo:     app/controller/ControllerPrivado.php
 * Descripción: Base de los controladores que exigen sesión iniciada (cualquier rol).
 *              En AJAX responde JSON 401 en vez de redirigir. Incluye ayudas comunes:
 *              token CSRF, respuestas JSON estándar, lectura segura de entradas y auditoría.
 */
require_once APP_PATH . '/controller/Controller.php';
require_once APP_PATH . '/model/Auditoria.php';

class ControllerPrivado extends Controller
{
    public function __construct()
    {
        if ($this->esAjax() && !Sesion::activa()) {
            $this->json(['ok' => false, 'tipo' => 'warning', 'mensaje' => 'Tu sesión expiró, inicia sesión de nuevo'], 401);
        }
        Sesion::requerirLogin();
    }

    /** Solo POST y con token CSRF válido; si no, responde error JSON. */
    protected function exigirPostConToken(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->fallo('Método no permitido', 405);
        }
        if (!Sesion::tokenValido($_POST['token'] ?? null)) {
            $this->fallo('La sesión del formulario expiró, recarga la página', 403);
        }
    }

    /** Respuesta JSON de éxito. $extra se mezcla con la respuesta (ej: la lista actualizada). */
    protected function ok(string $mensaje, array $extra = []): void
    {
        $this->json(array_merge(['ok' => true, 'tipo' => 'success', 'mensaje' => $mensaje], $extra));
    }

    /** Respuesta JSON de error. */
    protected function fallo(string $mensaje, int $codigo = 422, string $tipo = 'danger'): void
    {
        $this->json(['ok' => false, 'tipo' => $tipo, 'mensaje' => $mensaje], $codigo);
    }

    /** Lee un campo de POST como texto recortado (cadena vacía si falta o no es texto). */
    protected function postTexto(string $clave): string
    {
        $v = $_POST[$clave] ?? '';
        return is_string($v) ? trim($v) : '';
    }

    /** Lee un parámetro de la URL como texto recortado. */
    protected function getTexto(string $clave): string
    {
        $v = $_GET[$clave] ?? '';
        return is_string($v) ? trim($v) : '';
    }

    /**
     * Convierte una fecha en texto a 'Y-m-d H:i:s' (o 'Y-m-d' si $soloFecha).
     * Acepta los formatos de <input type="date"> y <input type="datetime-local">.
     * Devuelve null si viene vacía o es inválida.
     */
    protected function parseFecha(string $texto, bool $soloFecha = false): ?string
    {
        if ($texto === '') {
            return null;
        }
        $formatos = $soloFecha
            ? ['Y-m-d']
            : ['Y-m-d\TH:i', 'Y-m-d H:i', 'Y-m-d\TH:i:s', 'Y-m-d H:i:s'];
        foreach ($formatos as $formato) {
            $d = DateTime::createFromFormat('!' . $formato, $texto);
            $err = DateTime::getLastErrors();
            $limpio = !$err || ($err['warning_count'] === 0 && $err['error_count'] === 0);
            if ($d !== false && $limpio) {
                return $d->format($soloFecha ? 'Y-m-d' : 'Y-m-d H:i:s');
            }
        }
        return null;
    }

    /** Registra una acción en la auditoría (la descripción se recorta a 255 caracteres). */
    protected function auditar(string $tipo, string $detalle, ?int $idTarea = null): void
    {
        Auditoria::registrar(Sesion::id(), $tipo, mb_substr($detalle, 0, 255), $idTarea);
    }
}
