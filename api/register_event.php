<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = isset($_POST['event_id']) ? (int) $_POST['event_id'] : 0;
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    $user_id = isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] ? $_SESSION['user_id'] : null;

    if (!$event_id || !$full_name || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        exit('Please provide a valid event, name, and email address.');
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('SELECT max_capacity FROM events WHERE id = ? FOR UPDATE');
        $stmt->execute([$event_id]);
        $event = $stmt->fetch();
        if (!$event) {
            $pdo->rollBack();
            http_response_code(404);
            exit('Event not found.');
        }

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM registrations WHERE event_id = ?');
        $stmt->execute([$event_id]);
        if ((int) $stmt->fetchColumn() >= (int) $event['max_capacity']) {
            $pdo->rollBack();
            http_response_code(409);
            exit('This event is full.');
        }

        $ticket_code = 'ITHUB-' . strtoupper(bin2hex(random_bytes(12)));
        $stmt = $pdo->prepare('INSERT INTO registrations (event_id, full_name, email, ticket_code, user_id) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$event_id, $full_name, $email, $ticket_code, $user_id]);
        $pdo->commit();

        header('Location: ../ticket.php?code=' . urlencode($ticket_code));
        exit;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}
?>