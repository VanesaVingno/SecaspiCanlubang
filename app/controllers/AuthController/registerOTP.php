<?php
session_start();
header('Content-Type: application/json');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require '../../../vendor/autoload.php';

if (!isset($_SESSION['pending_user'])) {
    echo json_encode(['status' => 'error', 'message' => 'No registration found.']);
    exit;
}

$u = $_SESSION['pending_user'];
$new_otp = rand(100000, 999999);
$u['verification_code'] = $new_otp;
$_SESSION['pending_user'] = $u;
$_SESSION['otp_expiry'] = time() + 60;

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'vanesavingno@gmail.com';
    $mail->Password = 'aqrc bqcl fvue mems';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('vanesavingno@gmail.com', 'SECASPI Verification');
    $mail->addAddress($u['emailAddress']);
    $mail->isHTML(true);
    $mail->Subject = 'New Verification Code';
    $mail->Body = "<p>Your new code is: <b style='font-size:18px;'>$new_otp</b></p>";
    $mail->send();

    echo json_encode(['status' => 'success']);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $mail->ErrorInfo]);
}
