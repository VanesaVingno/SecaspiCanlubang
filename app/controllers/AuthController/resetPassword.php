<?php
session_start();
include __DIR__ . '/../../../config/connection.php';

if (!isset($_SESSION['reset_email'])) {
    header("Location: ./forgotPassword.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match!');</script>";
    } else {
        $new_password = password_hash($password, PASSWORD_DEFAULT);
        $email = $_SESSION['reset_email'];

        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE emailAddress = ?");
        $stmt->bind_param("ss", $new_password, $email);

        if ($stmt->execute()) {
            unset($_SESSION['reset_email'], $_SESSION['reset_otp'], $_SESSION['otp_expiry']);
            echo "<script>alert('Password reset successfully! You can now login.');window.location='./login.php';</script>";
        } else {
            echo "<script>alert('Something went wrong. Try again.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Reset Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body style="background-color:#fcf3f0; font-family: Poppins, sans-serif;">
<div class="container mt-5 p-4 bg-white rounded shadow" style="max-width:400px;">
  <h4 class="text-center mb-3">Reset Password</h4>
  
  <form method="POST" onsubmit="return validatePasswords();">
    
    <div class="mb-3 position-relative">
      <label>New Password</label>
      <input type="password" name="password" id="password" class="form-control" required style="padding-right: 40px;">
      <i class="fa-solid fa-eye toggle-eye" id="togglePassword" 
         style="position: absolute; right: 10px; top: 38px; cursor: pointer; color: gray;"></i>
    </div>

    <div class="mb-3 position-relative">
      <label>Confirm Password</label>
      <input type="password" name="confirm_password" id="confirm_password" class="form-control" required style="padding-right: 40px;">
      <i class="fa-solid fa-eye toggle-eye" id="toggleConfirm" 
         style="position: absolute; right: 10px; top: 38px; cursor: pointer; color: gray;"></i>
    </div>

    <button type="submit" class="btn btn-dark w-100">Reset Password</button>
    <div class="text-center mt-3">
      <a href="./login.php" style="text-decoration:none; color:#393f81;">Back to Login</a>
    </div>
  </form>
</div>

<script>
  // Password visibility toggle
  const togglePassword = document.querySelector("#togglePassword");
  const toggleConfirm = document.querySelector("#toggleConfirm");
  const password = document.querySelector("#password");
  const confirmPassword = document.querySelector("#confirm_password");

  togglePassword.addEventListener("click", function () {
    const type = password.getAttribute("type") === "password" ? "text" : "password";
    password.setAttribute("type", type);
    this.classList.toggle("fa-eye-slash");
  });

  toggleConfirm.addEventListener("click", function () {
    const type = confirmPassword.getAttribute("type") === "password" ? "text" : "password";
    confirmPassword.setAttribute("type", type);
    this.classList.toggle("fa-eye-slash");
  });

  // Password match validation
  function validatePasswords() {
    if (password.value !== confirmPassword.value) {
      alert("Passwords do not match!");
      return false;
    }
    return true;
  }
</script>

</body>
</html>
