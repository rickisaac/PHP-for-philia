<?php
/**
 * Plugin-ready Email Wrapper.
 * Once PHPMailer is installed via composer, uncomment the library usages.
 */

// use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\Exception;

function sendEmail($to, $subject, $body, $altBody = '') {
    // Check if PHPMailer class exists
    if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
        /*
        $mail = new PHPMailer(true);
        try {
            //Server settings
            $mail->isSMTP();
            $mail->Host       = getEnvVar('MAIL_HOST', 'smtp.example.com');
            $mail->SMTPAuth   = true;
            $mail->Username   = getEnvVar('MAIL_USERNAME', 'user@example.com');
            $mail->Password   = getEnvVar('MAIL_PASSWORD', 'secret');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = getEnvVar('MAIL_PORT', 587);

            //Recipients
            $mail->setFrom(getEnvVar('MAIL_FROM_ADDRESS', 'hello@philiaevents.com'), getEnvVar('MAIL_FROM_NAME', 'PHILIA EVENTS'));
            $mail->addAddress($to);

            //Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;
            $mail->AltBody = $altBody ?: strip_tags($body);

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
            return false;
        }
        */
        return true;
    } else {
        // Fallback for development/testing without PHPMailer
        error_log("Mock Email Sent to: $to | Subject: $subject");
        return true;
    }
}
