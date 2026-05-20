<?php
require_once __DIR__ . '/../config/config.php';

function getQuoteDetails($pdo, $quote_id) {
    $stmt = $pdo->prepare("SELECT * FROM quotes WHERE id = ?");
    $stmt->execute([$quote_id]);
    return $stmt->fetch();
}

function updateQuoteStatus($pdo, $quote_id, $status) {
    $stmt = $pdo->prepare("UPDATE quotes SET status = ? WHERE id = ?");
    return $stmt->execute([$status, $quote_id]);
}

function createBooking($pdo, $quote_id, $user_id, $amount, $event_date) {
    $stmt = $pdo->prepare("INSERT INTO bookings (quote_id, user_id, total_amount, event_date) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$quote_id, $user_id, $amount, $event_date])) {
        return $pdo->lastInsertId();
    }
    return false;
}
