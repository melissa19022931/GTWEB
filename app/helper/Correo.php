<?php

require_once APP_PATH . '/helper/PHPMailer/src/PHPMailer.php';
require_once APP_PATH . '/helper/PHPMailer/src/SMTP.php';

function EnviarCorreoElectronico($asunto, $contenido, $destinatario)
{
    try
    {
        require APP_PATH . '/config/correo.php';

        // Igual que el ejemplo del profesor:
        // si no hay contraseña configurada se simula el envío.
        if ($correoSalida === '' || $contrasennaSalida === '') {
            return true;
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

        $mail->send();

        return true;
    }
    catch (Exception $e)
    {
        return false;
    }
}