<?php
ob_start(); // Iniciar el buffer de salida

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require '../PHPMailer/Exception.php';
require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';

require_once __DIR__ . '/app_config.php';
require_once('conexion.php');
$correo_electronico = $_POST['correo_electronico'];
$query = "SELECT * FROM empleados WHERE correo_electronico = '$correo_electronico'";
$result = $conexion->query($query);
$row = $result->fetch_assoc();

if ($result->num_rows > 0) {
    //Create an instance; passing `true` enables exceptions
    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->isSMTP();                                                  
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = SMTP_AUTH;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->Port       = SMTP_PORT;
        $mail->SMTPSecure = SMTP_SECURE === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;

        if (empty(SMTP_USER) || empty(SMTP_PASS)) {
            throw new Exception('Falta configurar SMTP_USER/SMTP_PASS en app_config.local.php');
        }

        //Recipients
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($correo_electronico, $row['usuario'] ?? 'Usuario');
        $mail->CharSet = 'UTF-8';

        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = 'Recuperación de contraseña';
        $mail->Body    = 'Este es un correo generado para solicitar la recuperación de tu contraseña, por favor,
        visita la página <a href="' . BASE_URL . 'pages/cambiar_contraseña.php?id=' . $row['no_empleado'] . '">Recuperación de contraseñas</a>';
        $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

        $mail->SMTPDebug = 0;
        $mail->send();

        header("Location: ../pages/recuperar_contraseña_finalizar.php");
        exit(); // Detener la ejecución
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    header("Location: ../pages/recuperar_contraseña.php?error=No se encontro el correo electronico");
    exit(); // Detener la ejecución
}
