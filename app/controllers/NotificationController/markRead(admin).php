<?php
// mark_read.php
require_once __DIR__ . '/../../../config/connection.php';
session_start();

if (!isset($_SESSION['userId']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(400);
    echo json_encode(['success' => false]);
    exit;
}

$userId = (int)$_SESSION['userId'];
$notifId = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($notifId <= 0) {
    echo json_encode(['success' => false]);
    exit;
}

$stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND userId = ?");
$stmt->bind_param("ii", $notifId, $userId);
$success = $stmt->execute();
$stmt->close();

echo json_encode(['success' => (bool)$success]);
