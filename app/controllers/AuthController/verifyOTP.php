<?php
session_start();
include __DIR__ . '/../../../config/connection.php';

if (!isset($_SESSION['temp_user'])) {
    header("Location: ./registration.php");
    exit();
}

$temp = $_SESSION['temp_user'];
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enteredOtp = trim($_POST['otp']);

    if ($enteredOtp == $temp['otp'] && time() < $temp['otp_expire']) {
        // Insert verified user
        $stmt = $conn->prepare("INSERT INTO users 
            (firstName, lastName, gender, birthday, emailAddress, contactNo, maritalStatus, citizenship, location, username, type, password) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param(
            "ssssssssssss",
            $temp['firstName'], $temp['lastName'], $temp['gender'], $temp['birthday'],
            $temp['emailAddress'], $temp['contactNo'], $temp['maritalStatus'], $temp['citizenship'],
            $temp['location'], $temp['username'], $temp['type'], $temp['password']
        );

        if ($stmt->execute()) {
            unset($_SESSION['temp_user']);
            $_SESSION['registration_success'] = true;
            header("Location: ./login.php");
            exit();
        } else {
            $error = "Database error: " . $stmt->error;
        }
    } else {
        $error = "Invalid or expired OTP.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>OTP Verification</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body style="background-color: #fcf3f0; display:flex; justify-content:center; align-items:center; height:100vh;">
  <div class="card p-4" style="width:400px;">
    <h4 class="text-center mb-3">Email Verification</h4>
    <p class="text-center">Enter the OTP sent to <b><?= htmlspecialchars($temp['emailAddress']); ?></b></p>
    <form method="post">
      <input type="text" name="otp" maxlength="6" class="form-control mb-3 text-center" placeholder="Enter OTP" required>
      <button type="submit" class="btn btn-success w-100">Verify OTP</button>
    </form>
  </div>

  <?php if ($error): ?>
    <script>
      Swal.fire({
        icon: 'error',
        title: 'Verification Failed',
        text: '<?= $error ?>'
      });
    </script>
  <?php endif; ?>
</body>
</html>
