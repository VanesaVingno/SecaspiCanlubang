<?php
session_start();
require_once __DIR__ . '/../../../config/connection.php';

if (!isset($_SESSION['userId'], $_SESSION['type'])) {
    echo '<div class="text-center text-muted">Session expired</div>';
    exit;
}

$currentRole = strtolower($_SESSION['type']);

if ($currentRole !== 'admin') {
    echo '<div class="text-center text-danger">Unauthorized</div>';
    exit;
}

$query = "
    SELECT *
    FROM notifications
    WHERE target = 'admin'
    ORDER BY created_at DESC
";

$stmt = $conn->prepare($query);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        echo '
        <div class="notif-item p-3 border-bottom ' . ((int)$row['is_read'] === 0 ? 'unread' : '') . '">
            <div class="fw-bold">' . htmlspecialchars($row['message']) . '</div>
            <small class="text-muted">
                ' . date("M d, Y h:i A", strtotime($row['created_at'])) . '
            </small>
        </div>';
    }
} else {
    echo '<div class="text-center text-muted">No notifications</div>';
}
