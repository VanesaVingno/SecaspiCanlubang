<?php
session_start();
include __DIR__ . '/../../../config/connection.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../../vendor/autoload.php'; // make sure PHPMailer is installed via Composer

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    $stmt = $conn->prepare("SELECT userId, emailAddress FROM users WHERE emailAddress = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        $otp = rand(100000, 999999);
        $_SESSION['reset_email'] = $email;
        $_SESSION['reset_otp'] = $otp;
        $_SESSION['otp_expiry'] = time() + 300;

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'vanesavingno@gmail.com'; 
            $mail->Password = 'yihhpwximogpptap';   
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('vanesavingno@gmail.com', 'Reset Password');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Your Password Reset OTP';
            $mail->Body = "<p>Your OTP for password reset is: <b>$otp</b></p><p>It will expire in 5 minutes.</p>";

            $mail->send();

            echo "<script>
                alert('OTP sent to your email!');
                window.location.href='./verifyResetOTP.php';
            </script>";
        } catch (Exception $e) {
            echo "<script>alert('Failed to send OTP. Try again later.');</script>";
        }
    } else {
        echo "<script>alert('Email not found!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body style="background-color:#fcf3f0;">
<div class="container mt-5 p-4 bg-white rounded shadow" style="max-width:400px;">
    <h4 class="text-center mb-3">Forgot Password</h4>
    <form method="POST">
        <div class="mb-3">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" required />
        </div>
        <button type="submit" class="btn btn-dark w-100">Send OTP</button>
        <div class="text-center mt-3">
            <a href="./login.php" style="text-decoration:none;">Back to Login</a>
        </div>
    </form>
</div>
</body>
</html>
