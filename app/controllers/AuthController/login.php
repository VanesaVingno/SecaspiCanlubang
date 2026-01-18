<?php
session_start();
include __DIR__ . '/../../../config/connection.php';

$error = [];
$registration_success = isset($_SESSION['registration_success']) ? $_SESSION['registration_success'] : false;
unset($_SESSION['registration_success']);

if (isset($_POST['submit'])) {
  $username = trim($_POST['username']);
  $password = $_POST['password'];

  $stmt = $conn->prepare("SELECT userId, firstName, lastName, username, password, type FROM users WHERE username = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($user = $result->fetch_assoc()) {
    if (password_verify($password, $user['password'])) {
      session_regenerate_id(true);
      $_SESSION['firstName'] = $user['firstName'];
      $_SESSION['lastName']  = $user['lastName'];
      $_SESSION['userId']    = $user['userId'];
      $_SESSION['type']      = $user['type'];

      if ($user['type'] === 'admin') {
        $_SESSION['admin_name'] = $user['firstName'];
        header('Location: ../../views/Admin/Dashboard/adminHomepage.php');
        exit();
      } else {
        $_SESSION['user_name'] = $user['firstName'];
        $_SESSION['type']      = $user['type'];

        if (!empty($_GET['redirect'])) {
          $redirect = $_GET['redirect'];
          if (isset($_GET['animalId'])) {
            $animalId = intval($_GET['animalId']);
            header("Location: $redirect?animalId=" . urlencode($animalId));
          } else {
            header("Location: $redirect");
          }
        } else {
          header('Location: ../../views/User/Homepage/dashboardV2.php');
        }
        exit();
      }
    } else {
      $error[] = 'Incorrect password!';
    }
  } else {
    $error[] = 'User not found!';
  }
  $stmt->close();
}
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,700&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body {
      font-family: "Poppins", sans-serif;
      margin: 0;
      text-align: center;
      background-image: url('../../../assets/img/auth/pic6.jpg');
      backdrop-filter: blur(8px);
      background-color: rgba(255, 255, 255, 0.5);
    }

    .input-group {
      margin: 10px 0;
      display: flex;
      flex-direction: column;
    }

    .input-group label {
      text-align: left;
      margin-bottom: 5px;
    }

    .input-group input {
      height: 30px;
      padding: 5px 10px;
      font-size: 16px;
      border-radius: 5px;
      border: 1px solid gray;
      width: 100%;
    }

    .login {
      background-color: #cc7b60;
    }

    .login:hover {
      background-color: #885240;
    }

    .containerAbi {
      background-color: #fcf3f0;
    }

    .modal-body {
      text-align: left;
      font-size: 14px;
      line-height: 1.6;
    }
  </style>
</head>

<body>
  <section class="vh-100">
    <div class="container py-5 h-100">
      <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col col-xl-10">
          <div class="card containerAbi" style="border-radius: 1rem;">
            <div class="row g-0">
              <div class="col-md-6 col-lg-5 d-none d-md-block">
                <img src="../../../assets/img/auth/dog.jpg" alt="login form" class="img-fluid" style="border-radius: 1rem 0 0 1rem; height:100%;" />
              </div>
              <div class="col-md-6 col-lg-7 d-flex align-items-center">
                <div class="card-body p-4 p-lg-5 text-black">

                  <form method="post">
                    <div class="d-flex justify-content-center align-items-center mb-3 pb-1">
                      <img src="../../../assets/img/auth/logo-modified.png" style="width:80px; height:90px; margin-bottom:20px;">
                    </div>

                    <h5 class="fw-normal mb-3 pb-3" style="margin-top:-40px; font-weight:bold;">Sign into your account</h5>
                    <?php if (!empty($error)) foreach ($error as $err) echo "<span style='color:red;'>$err</span>"; ?>

                    <div class="input-group">
                      <label>Username</label>
                      <input type="text" name="username" required>
                    </div>

                    <div class="input-group">
                      <label>Password</label>
                      <div style="position: relative;">
                        <input type="password" name="password" id="password" required style="padding-right:35px;">
                        <i class="fa-solid fa-eye" id="togglePassword" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); cursor:pointer; color:gray;"></i>
                      </div>
                    </div>

                    <div style="text-align:right; margin-top:5px;">
                      <a href="./forgotPassword.php" style="font-size:14px; color:#393f81; text-decoration:underline;">Forgot password?</a>
                    </div>

                    <div class="pt-1 mb-4">
                      <button class="btn btn-dark btn-lg w-100 login" type="submit" name="submit">Login</button>
                    </div>

                    <p style="color:#393f81;">Don't have an account?
                      <a href="./registration.php" style="color:#393f81; text-decoration:underline;">Register here</a>
                    </p>

                    <!-- Terms and Policy links -->
                    <a href="#" class="small text-muted me-2" data-bs-toggle="modal" data-bs-target="#termsModal">Terms of Use</a>
                    <a href="#" class="small text-muted" data-bs-toggle="modal" data-bs-target="#privacyModal">Privacy Policy</a>
                  </form>

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Terms of Use Modal -->
  <div class="modal fade" id="termsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Terms of Use</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p>Welcome to SECASPI. By using this website, you agree to the following terms:</p>
          <ul>
            <li>You will use the platform responsibly and only for legitimate adoption or animal care-related activities.</li>
            <li>You agree not to submit false information or misuse any part of the system.</li>
            <li>All content, including images and text, belongs to the shelter and cannot be reproduced without permission.</li>
            <li>The shelter reserves the right to suspend or remove any account that violates these terms.</li>
          </ul>
          <p>For questions about these terms, please contact our shelter management through the official contact form.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Privacy Policy Modal -->
  <div class="modal fade" id="privacyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Privacy Policy</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p>SECASPI values your privacy. We collect and store only necessary personal information to provide our services.</p>
          <ul>
            <li>Your data (such as name, email, and adoption records) are kept confidential and secure.</li>
            <li>We do not share your information with third parties without your consent.</li>
            <li>You have the right to request deletion or correction of your data at any time.</li>
            <li>Cookies may be used to improve user experience, but no sensitive data is stored in them.</li>
          </ul>
          <p>By continuing to use this platform, you consent to the collection and use of your data as described above.</p>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Toggle password visibility
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    togglePassword.addEventListener('click', function() {
      const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
      password.setAttribute('type', type);
      this.classList.toggle('fa-eye-slash');
    });
  </script>

</body>

</html>