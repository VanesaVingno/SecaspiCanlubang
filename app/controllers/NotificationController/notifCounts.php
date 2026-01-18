<?php
// notifications_count.php
require_once __DIR__ . '/../../../config/connection.php';
session_start();

if (!isset($_SESSION['userId'])) {
    echo json_encode(['count' => 0]);
    exit;
}

$userId = (int)$_SESSION['userId'];

$stmt = $conn->prepare("SELECT COUNT(*) FROM notifications WHERE userId = ? AND target='user' AND is_read = 0");
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($count);
$stmt->fetch();
$stmt->close();

echo json_encode(['count' => (int)$count]);
