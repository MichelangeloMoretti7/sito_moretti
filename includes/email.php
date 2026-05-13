<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/phpmailer/src/Exception.php';
require_once __DIR__ . '/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/phpmailer/src/SMTP.php';

function inviaEmailBenvenuto(string $email, string $nome): bool {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'mikymoro04@gmail.com';
        $mail->Password   = 'fomt bckh mvkc ihol';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('mikymoro04@gmail.com', 'Volontariato');
        $mail->addAddress($email, $nome);

        $mail->isHTML(false);
        $mail->Subject = 'Benvenuto nella piattaforma di volontariato!';
        $mail->Body    = "Ciao $nome,\n\n"
                       . "Grazie per esserti registrato!\n"
                       . "Ora puoi sostenere progetti di volontariato.\n\n"
                       . "-- Team Volontariato";

        $mail->send();
        return true;

    } catch (Exception $e) {
        return false;
    }
}