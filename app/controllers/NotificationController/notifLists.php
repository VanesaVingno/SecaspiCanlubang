<?php
// notifications_list.php
require_once __DIR__ . '/../../../config/connection.php';
session_start();

if (!isset($_SESSION['userId'])) {
    echo '<div class="text-center p-2">Not signed in</div>';
    exit;
}

$userId = (int)$_SESSION['userId'];

$stmt = $conn->prepare("SELECT id, title, message, is_read, created_at FROM notifications 
                        WHERE userId = ? AND target='user' ORDER BY created_at DESC LIMIT 10");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo '<div class="text-center p-2">No notifications</div>';
} else {
    while ($row = $result->fetch_assoc()) {
        $unreadClass = $row['is_read'] == 0 ? 'unread' : '';
        $id = (int)$row['id'];
        $title = htmlspecialchars($row['title']);
        $message = $row['message'];
        $time = date('M d, Y h:i A', strtotime($row['created_at']));

        echo "<div class='notif-item p-2 border-bottom {$unreadClass}' data-id='{$id}'>
                <div class='fw-semibold'>{$title}</div>
                <div class='small'>{$message}</div>
                <div class='text-muted small'>{$time}</div>
              </div>";
    }
}
$stmt->close();
