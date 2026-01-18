<?php
include '../../../../config/connection.php';
session_start();

$userId = $_SESSION['userId'];

// Fetch latest 5 notifications
$sql = "SELECT id, title, message, created_at, is_read 
        FROM user_notif
        WHERE userId = ? 
        ORDER BY created_at DESC 
        LIMIT 5";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$notifications = [];
while ($row = $result->fetch_assoc()) {
    $notifications[] = $row;
}

echo json_encode([
    'count' => count($notifications),
    'notifications' => $notifications
]);
?>
