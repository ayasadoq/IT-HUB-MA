<?php
session_start();
require_once '../config/database.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = isset($_POST['event_id']) ? (int) $_POST['event_id'] : 0;
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);

    // Get user_id if logged in
    $user_id = isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] ? $_SESSION['user_id'] : null;

    if ($event_id && $full_name && $email) {
        // Generate Unique Ticket Code
        $ticket_code = "ITHUB-" . strtoupper(substr(md5(uniqid()), 0, 8));

        try {
            $stmt = $pdo->prepare("INSERT INTO registrations (event_id, full_name, email, ticket_code, user_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$event_id, $full_name, $email, $ticket_code, $user_id]);

            // Redirect to Ticket Page
            header("Location: ../ticket.php?code=" . $ticket_code);
            exit;
        } catch (PDOException $e) {
            die("Registration Failed: " . $e->getMessage());
        }
    } else {
        die("Invalid Input");
    }
}
?>