<?php
session_start();
require_once __DIR__ . '/../../../config/connection.php';

header('Content-Type: application/json');

if (!isset($_SESSION['userId'], $_SESSION['type'])) {
    echo json_encode(["count" => 0, "html" => ""]);
    exit;
}

$currentUser = (int) $_SESSION['userId'];
$currentRole = strtolower($_SESSION['type']);

$html = '';
$countUnread = 0;

/* =========================
   QUERY
========================= */
if ($currentRole === 'admin') {
    $stmt = $conn->prepare("
        SELECT id, title, message, created_at, is_read
        FROM notifications
        WHERE target = 'admin'
        ORDER BY created_at DESC
        LIMIT 5
    ");
} else {
    $stmt = $conn->prepare("
        SELECT id, title, message, created_at, is_read
        FROM notifications
        WHERE userId = ?
          AND target = 'user'
        ORDER BY created_at DESC
        LIMIT 5
    ");
    $stmt->bind_param("i", $currentUser);
}

$stmt->execute();
$res = $stmt->get_result();

/* =========================
   SAME LAYOUT AS MODAL
========================= */
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {

        if ((int)$row['is_read'] === 0) {
            $countUnread++;
        }

        $html .= '
        <div class="notif-item '.((int)$row['is_read'] === 0 ? 'unread' : '').'" data-id="'.$row['id'].'">
            
            <div class="notif-icon">
                <i class="fas fa-bell"></i>
            </div>

            <div class="notif-body">
                <div class="notif-title-row">
                    <span class="notif-title">
                        '.htmlspecialchars($row['title'] ?? 'Notification').'
                    </span>
                    <span class="notif-time">
                        '.date("h\\h \\a\\g\\o", strtotime($row['created_at'])).'
                    </span>
                </div>

                <p class="notif-message">
                    '.htmlspecialchars_decode($row['message']).'
                </p>
            </div>

        </div>';
    }
} else {
    $html = '<div class="text-center text-muted p-3">No notifications</div>';
}

echo json_encode([
    "count" => $countUnread,
    "html"  => $html
]);
