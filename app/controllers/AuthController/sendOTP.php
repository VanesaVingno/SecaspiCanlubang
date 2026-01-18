<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require __DIR__ . '/../../../vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $otp = rand(100000,999999);
    $_SESSION['otp'] = $otp;
    $_SESSION['otp_expire'] = time() + 60;

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'vanesavingno@gmail.com';
        $mail->Password = 'Secaspi@2025'; 
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('vanesavingno@gmail.com', 'SECASPI Verification');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Your SECASPI OTP Code';
        $mail->Body = "<p>Your One-Time Password (OTP) is:</p><h2 style='color:#e3896b;'>$otp</h2><p>Valid for 1 minute.</p>";
        $mail->send();
        echo json_encode(['status'=>'success']);
    } catch (Exception $e) {
        echo json_encode(['status'=>'error','message'=>'Failed to send OTP.']);
    }
}
?>
