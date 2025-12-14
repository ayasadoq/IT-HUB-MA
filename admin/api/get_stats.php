<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once '../../config/database.php';

// Fetch real-time stats
$stats = [
    'events' => $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn(),
    'registrations' => $pdo->query("SELECT COUNT(*) FROM registrations")->fetchColumn(),
    'categories' => $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn(),
    'revenue' => $pdo->query("SELECT SUM(price) FROM events e JOIN registrations r ON e.id = r.event_id")->fetchColumn() ?: 0
];

header('Content-Type: application/json');
echo json_encode($stats);
?>