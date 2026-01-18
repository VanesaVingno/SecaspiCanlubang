<?php
session_start();
if (!isset($_SESSION['reset_email'])) {
    header("Location: ./forgotPassword.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entered_otp = trim($_POST['otp']);

    if (time() > $_SESSION['otp_expiry']) {
        echo "<script>alert('OTP expired. Please request again.');window.location='./forgotPassword.php';</script>";
        exit();
    }

    if ($entered_otp == $_SESSION['reset_otp']) {
        header("Location: ./resetPassword.php");
        exit();
    } else {
        echo "<script>alert('Invalid OTP!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Verify OTP</title>
  <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body style="background-color:#fcf3f0;">
<div class="container mt-5 p-4 bg-white rounded shadow" style="max-width:400px;">
  <h4 class="text-center mb-3">Verify OTP</h4>
  <form method="POST">
    <div class="mb-3">
      <label>Enter OTP</label>
      <input type="text" name="otp" class="form-control" required />
    </div>
    <button type="submit" class="btn btn-dark w-100">Verify</button>
  </form>
</div>
</body>
</html>
