<?php
include '../../../config/connection.php';
session_start();

$userId  = $_SESSION['userId'];
$notifId = $_POST['id'];

$stmt = $conn->prepare("
    DELETE FROM notifications 
    WHERE id = ? AND userId = ?
");
$stmt->bind_param("ii", $notifId, $userId);
$stmt->execute();

echo json_encode(['success' => true]);
