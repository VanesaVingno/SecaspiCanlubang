<?php
require_once __DIR__ . '/../../../config/connection.php';

$result = $conn->query("
    SELECT n.id, n.title, n.message, n.created_at, n.is_read, n.type,
           u.firstName, u.lastName
    FROM notifications n
    JOIN users u ON n.userId = u.userId
    WHERE n.target = 'admin'
    ORDER BY n.created_at DESC
");

$notifCount = 0;
$html = "";

while($row = $result->fetch_assoc()) {

    if ($row['is_read'] == 0) {
        $notifCount++;
    }

    // Choose icon based on type
    $icon = ($row['type'] == 'adoption')
        ? "<i class='fas fa-paw text-warning'></i>"
        : "<i class='fas fa-calendar text-primary'></i>";

    $html .= "
        <a class='dropdown-item notif-item'>
            $icon <b>{$row['title']}</b><br>
            <span class='notif-message'>{$row['message']}</span>
            <div class='notif-time'>{$row['created_at']}</div>
        </a>
    ";
}

if ($html == "") {
    $html = "<p class='empty'>No notifications</p>";
}

echo json_encode([
    "html" => $html,
    "count" => $notifCount
]);
