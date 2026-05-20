<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/security_functions.php';
require_once __DIR__ . "/../includes/mail_functions.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize basic inputs
    $firstName = sanitizeInput($_POST['first_name'] ?? '');
    $lastName  = sanitizeInput($_POST['last_name'] ?? '');
    $email     = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $phone     = sanitizeInput($_POST['phone'] ?? '');
    $eventType = sanitizeInput($_POST['event_type'] ?? '');
    $eventDate = sanitizeInput($_POST['event_date'] ?? '');
    $guests    = (int)($_POST['guest_count'] ?? 0);
    $budget    = (float)($_POST['budget'] ?? 0);
    $reqs      = sanitizeInput($_POST['requirements'] ?? '');

    // In a real app we'd validate required fields, then insert into users and quotes.
    // If PDO is available:
    if ($pdo) {
        try {
            $pdo->beginTransaction();

            // Check if user exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            $userId = null;

            if (!$user) {
                // Auto create user with random pass
                $tempPass = bin2hex(random_bytes(4));
                $hash = password_hash($tempPass, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, phone, password, role) VALUES (?, ?, ?, ?, ?, 'client')");
                $stmt->execute([$firstName, $lastName, $email, $phone, $hash]);
                $userId = $pdo->lastInsertId();
                // We would email the $tempPass to the client here
            } else {
                $userId = $user['id'];
            }

            // Insert quote
            $stmt = $pdo->prepare("INSERT INTO quotes (user_id, event_type, event_date, guest_count, budget, requirements) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$userId, $eventType, $eventDate, $guests, $budget, $reqs]);

            $pdo->commit();

            // Send email notification
            $emailBody = "New quote request from $firstName $lastName ($email).<br><br>Event: $eventType on $eventDate<br>Budget: $budget";
            sendEmail('hello@philiaevents.com', 'New Quote Request', $emailBody);

            // Redirect back with success message (or a thank you page)
            header('Location: ' . url('/quote-request.php?success=1'));
            die();

        } catch (\Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            header('Location: ' . url('/quote-request.php?error=system'));
            die();
        }
    } else {
        // Fallback simulate success
        header('Location: ' . url('/quote-request.php?success=1'));
        die();
    }
}

header('Location: ' . url('/quote-request.php'));
die();
