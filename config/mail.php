<?php

require_once __DIR__ . '/../email/phpmailer/src/Exception.php';
require_once __DIR__ . '/../email/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/../email/phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function enviarEmail(string $paraEmail, string $paraNome, string $assunto, string $corpoHtml): bool {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'grupo1fogoes@gmail.com';
        $mail->Password   = 'ukuizoabpmyjzoke';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('grupo1fogoes@gmail.com', 'Meireles Connect');
        $mail->addAddress($paraEmail, $paraNome);

        $mail->isHTML(true);
        $mail->Subject = $assunto;
        $mail->Body    = $corpoHtml;

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('Erro ao enviar email: ' . $mail->ErrorInfo);
        return false;
    }
}
?>
