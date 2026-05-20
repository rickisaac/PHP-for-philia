<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/security_functions.php';
require_once __DIR__ . "/../includes/mail_functions.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $subject = sanitizeInput($_POST['subject'] ?? '');
    $message = sanitizeInput($_POST['message'] ?? '');

    if ($pdo) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_inquiries (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $subject, $message]);

            // Send email notification
            $emailBody = "New contact inquiry from $name ($email).<br><br>Subject: $subject<br>Message: $message";
            sendEmail('hello@philiaevents.com', 'New Contact Inquiry', $emailBody);

            // Redirect with success
            header('Location: ' . url('/contact.php?success=1'));
            die();
        } catch (\Exception $e) {
            header('Location: ' . url('/contact.php?error=system'));
            die();
        }
    } else {
        header('Location: ' . url('/contact.php?success=1'));
        die();
    }
}
header('Location: ' . url('/contact.php'));
die();
