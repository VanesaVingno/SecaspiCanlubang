<?php
include '../../../config/connection.php';
session_start();

$userId = $_SESSION['userId'];

$stmt = $conn->prepare("
    SELECT id, title, message, created_at, is_read
    FROM notifications
    WHERE userId = ? AND target = 'user'
    ORDER BY created_at DESC
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$html  = '';
$count = 0;

while ($row = $result->fetch_assoc()) {

    $isUnread = $row['is_read'] == 0;
    if ($isUnread) $count++;

    $html .= '<li class="notif-item ' . ($isUnread ? 'unread' : '') . '"
        data-id="' . $row['id'] . '"
        data-title="' . htmlspecialchars($row['title']) . '"
        data-message="' . htmlspecialchars($row['message']) . '"
        data-date="' . date("M d, Y h:i A", strtotime($row['created_at'])) . '"
    >
        <div>
            <strong>' . htmlspecialchars($row['title']) . '</strong>
            <small>' . date("M d, Y", strtotime($row['created_at'])) . '</small>
        </div>
    </li>';
}

if ($html === '') {
    $html = "<li class='empty'>No notifications</li>";
}

echo json_encode([
    'html'  => $html,
    'count' => $count
]);
