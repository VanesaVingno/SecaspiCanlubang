<?php
require_once __DIR__ . '/../../../config/connection.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../../../vendor/autoload.php';
if (isset($_POST['id'], $_POST['status'])) {
    $id = intval($_POST['id']);
    $status = $_POST['status'];
    $reason = isset($_POST['reason']) ? trim($_POST['reason']) : '';

    // ✅ 1. Update schedule_list table
    $sql = "UPDATE schedule_list 
            SET status = ?, reason = ?, updated_at = NOW() 
            WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $status, $reason, $id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        // ✅ 2. Get user info for notification
        $query = "SELECT s.userId, u.firstName, u.lastName
                  FROM schedule_list s
                  JOIN users u ON s.userId = u.userId
                  WHERE s.id = ?";
        $stmt2 = $conn->prepare($query);
        $stmt2->bind_param("i", $id);
        $stmt2->execute();
        $res = $stmt2->get_result()->fetch_assoc();

        $userId = $res['userId'];
        $email = $res['emailAddress'];
        $userName = $res['firstName'] . ' ' . $res['lastName'];




        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'vanesavingno@gmail.com';
            $mail->Password = 'yihhpwximogpptap'; // Gmail App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('vanesavingno@gmail.com', 'SECASPI Appointment Status');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Appointment Status Update - SECASPI';
            if ($status == 'Approved') {
                $mail->Body = "<p>Hello <b>{$res['firstName']}</b>,</p>
               <p>We are pleased to inform you that your appointment with <b>SECASPI</b> has been <b>APPROVED</b>.</p>
               <p>Your appointment is now confirmed and is currently being processed.</p>
               <p>Please wait for further instructions regarding your appointment schedule.</p>";
            } else {
                $mail->Body = "<p>Hello <b>{$res['firstName']}</b>,</p>
               <p>We regret to inform you that your appointment with <b>SECASPI</b> has been <b>DISAPPROVED</b>.</p>
               <p><b>Reason:</b> {$reason}</p>
               <p>You may update your information or submit a new appointment request once the issue has been addressed.</p>
               <p>If you have questions or need clarification, please contact our office through the official channels.</p>";
            }

            $mail->send();
        } catch (Exception $e) {
            $errors[] = "Mailer Error: " . $mail->ErrorInfo;
        }
        // ✅ 3. Insert notification for the user
        $title = "Appointment " . $status;
        $message = "Your appointment request has been " . strtolower($status) . ".";
        if ($status === 'Disapproved' && !empty($reason)) {
            $message .= " Reason: " . htmlspecialchars($reason);
        }

        $notif = "INSERT INTO notifications (userId, receiverId, type, title, message, created_at)
                  VALUES (?, ?, 'appointment', ?, ?, NOW())";
        $stmt3 = $conn->prepare($notif);
        $stmt3->bind_param("iiss", $userId, $userId, $title, $message);
        $stmt3->execute();

        echo "success";
    } else {
        echo "error";
    }
} else {
    echo "invalid";
}
