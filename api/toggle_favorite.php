<?php
session_start();
require_once '../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

// Get JSON data
$data = json_decode(file_get_contents('php://input'), true);
$event_id = isset($data['event_id']) ? (int) $data['event_id'] : 0;
$action = isset($data['action']) ? $data['action'] : '';
$user_id = $_SESSION['user_id'];

if (!$event_id || !in_array($action, ['add', 'remove'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

try {
    if ($action === 'add') {
        // Add to favorites
        $stmt = $pdo->prepare("INSERT INTO user_favorites (user_id, event_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $event_id]);
        echo json_encode(['success' => true, 'message' => 'Added to favorites']);
    } else {
        // Remove from favorites
        $stmt = $pdo->prepare("DELETE FROM user_favorites WHERE user_id = ? AND event_id = ?");
        $stmt->execute([$user_id, $event_id]);
        echo json_encode(['success' => true, 'message' => 'Removed from favorites']);
    }
} catch (PDOException $e) {
    // Handle duplicate entry error
    if ($e->getCode() == 23000) {
        echo json_encode(['success' => false, 'message' => 'Already in favorites']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
}
?>