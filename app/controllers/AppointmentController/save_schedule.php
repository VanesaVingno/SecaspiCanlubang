<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include __DIR__ . '/../../../config/connection.php';
session_start();

if (!isset($_SESSION['userId'])) {
    header('location: ../../controllers/AuthController/login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $userId      = $_SESSION['userId'];
    $purpose     = $_POST['purpose'] ?? '';
    $otherPurpose = trim($_POST['other_purpose'] ?? '');
    $description = $_POST['description'] ?? '';
    $start       = $_POST['start_datetime'] ?? '';
    $end         = $_POST['end_datetime'] ?? '';

    // Determine title
    if ($purpose === 'Others' && $otherPurpose !== '') {
        $title = $otherPurpose;
    } else {
        $title = $purpose;
    }

    // ✅ Safety validation
    if (empty($title) || empty($start) || empty($end)) {
        die("Invalid appointment data.");
    }

    if (strtotime($end) < strtotime($start)) {
        die("End time cannot be earlier than start time.");
    }

    // 1️⃣ Save appointment
    $stmt = $conn->prepare("
        INSERT INTO schedule_list 
        (userId, title, description, start_datetime, end_datetime, status, created_at)
        VALUES (?, ?, ?, ?, ?, 'Pending', NOW())
    ");
    $stmt->bind_param("issss", $userId, $title, $description, $start, $end);

    if ($stmt->execute()) {

        // 2️⃣ Notify admin
        $adminQ = $conn->query("SELECT userId FROM users WHERE type='admin' LIMIT 1");
        $admin  = $adminQ->fetch_assoc();

        if ($admin) {
            $adminId = (int)$admin['userId'];

            $userQ = $conn->prepare("SELECT firstName, lastName FROM users WHERE userId = ?");
            $userQ->bind_param("i", $userId);
            $userQ->execute();
            $userQ->bind_result($fn, $ln);
            $userQ->fetch();
            $userQ->close();

            $senderName = trim($fn . ' ' . $ln);

            $notifTitle = "New Appointment Request";
            $notifMsg = "<b>{$senderName}</b> set an appointment for <b>{$title}</b><br>
                         Date: " . date("M d, Y h:i A", strtotime($start)) . " - " .
                         date("M d, Y h:i A", strtotime($end));

            $notif = $conn->prepare("
                INSERT INTO notifications
                (userId, target, type, title, message, is_read, created_at)
                VALUES (?, 'admin', 'appointment', ?, ?, 0, NOW())
            ");
            $notif->bind_param("iss", $adminId, $notifTitle, $notifMsg);
            $notif->execute();
            $notif->close();
        }
?>
<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<script>
Swal.fire({
    icon: 'success',
    title: 'Appointment Created Successfully!',
    confirmButtonColor: '#3085d6'
}).then(() => {
    window.location.href = '../../views/User/Appointment/appointment.php';
});
</script>
</body>
</html>
<?php
    } else {
        die("Failed to save appointment.");
    }
}
?>
