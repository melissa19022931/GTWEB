<?php

require_once APP_PATH . '/helper/PHPMailer/src/PHPMailer.php';
require_once APP_PATH . '/helper/PHPMailer/src/SMTP.php';

function EnviarCorreoElectronico($asunto, $contenido, $destinatario, $envioReal = false)
{
    try
    {
        if (!is_file(APP_PATH . '/config/correo.php')) {
            return false;
        }
        require APP_PATH . '/config/correo.php';

        // Los recordatorios conservan la simulación; recuperar exige envío real.
        if (empty($correoSalida) || empty($contrasennaSalida)) {
            return !$envioReal;
        }

        $mail = new PHPMailer();

        $mail->CharSet = 'UTF-8';

        $mail->isSMTP();
        $mail->isHTML(true);

        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        $mail->SMTPAuth = true;

        $mail->Username = $correoSalida;
        $mail->Password = $contrasennaSalida;

        $mail->setFrom(
            $correoSalida,
            'Gestor de Tareas WEB'
        );

        $mail->addAddress($destinatario);

        $mail->Subject = $asunto;
        $mail->Body = $contenido;

        return $mail->send();
    }
    catch (Throwable $e)
    {
        return false;
    }
}