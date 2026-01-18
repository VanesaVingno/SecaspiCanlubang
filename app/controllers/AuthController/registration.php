<?php
session_start();
include __DIR__ . '/../../../config/connection.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require __DIR__ . '/../../../vendor/autoload.php';

$errors = [];
$old = []; // store old inputs

$fields = ['firstName','lastName','gender','birthday','emailAddress','contactNo','maritalStatus','citizenship','location','username'];
foreach ($fields as $f) {
    $old[$f] = trim($_POST[$f] ?? '');
}

$old['type'] = $_POST['type'] ?? '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and store old values
    $fields = ['firstName','lastName','gender','birthday','emailAddress','contactNo','maritalStatus','citizenship','location','username','type'];
    foreach ($fields as $f) {
        $old[$f] = trim($_POST[$f] ?? '');
    }

    $password  = $_POST['password'] ?? '';
    $cPassword = $_POST['cPassword'] ?? '';

    // ✅ Check username
    $stmt = $conn->prepare("SELECT userId FROM users WHERE username = ?");
    $stmt->bind_param("s", $old['username']);
    $stmt->execute(); $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errors[] = 'Username already exists!';
    }
    $stmt->close();

    // ✅ Check email
    $stmt = $conn->prepare("SELECT userId FROM users WHERE emailAddress = ?");
    $stmt->bind_param("s", $old['emailAddress']);
    $stmt->execute(); $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errors[] = 'Email address already exists!';
    }
    $stmt->close();

    // ✅ Check contact number
    $stmt = $conn->prepare("SELECT userId FROM users WHERE contactNo = ?");
    $stmt->bind_param("s", $old['contactNo']);
    $stmt->execute(); $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errors[] = 'Contact number already exists!';
    }
    $stmt->close();
    
    $birthday = DateTime::createFromFormat('Y-m-d', $old['birthday']);
    $today = new DateTime();
    $age = $today->diff($birthday)->y;
    
    if ($age < 18) {
        $errors[] = "You must be at least 18 years old to register.";
    }

    // ✅ Check password match
    if ($password !== $cPassword) {
        $errors[] = 'Passwords do not match!';
    }

    if (empty($errors)) {
        // ✅ Generate OTP
        $otp = rand(100000, 999999);

        // ✅ Send OTP email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'vanesavingno@gmail.com';
            $mail->Password = 'yihhpwximogpptap'; // Gmail App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('vanesavingno@gmail.com', 'SECASPI Registration');
            $mail->addAddress($old['emailAddress']);
            $mail->isHTML(true);
            $mail->Subject = 'Your OTP Verification Code';
            $mail->Body = "<p>Hello <b>{$old['firstName']}</b>,</p>
                           <p>Your OTP code is: <b>$otp</b></p>
                           <p>This code will expire in 5 minutes.</p>";

            $mail->send();

            $_SESSION['temp_user'] = [
                ...$old,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'otp' => $otp,
                'otp_expire' => time() + 300
            ];

            header("Location: ./verifyOTP.php");
            exit();
        } catch (Exception $e) {
            $errors[] = "Mailer Error: " . $mail->ErrorInfo;
        }
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.2.0/mdb.min.css" rel="stylesheet"/>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.2.0/mdb.umd.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
   

    <style>
        body {
            font-family: "Poppins", sans-serif;
            margin: 0px;
            text-align: center;
            /* background-color: yellow; */
        }

        @media (min-width: 1025px) {
            .h-custom {
            height: 100vh !important;
            }
        }

        .input-group {
            margin: 10px 0px;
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
            box-sizing: border-box; 
        }

        .submit {
            background-color: #e3896b;
        }

        .submit:hover{
            background-color: #885240;
        }
        
        .containerAbi {
          background-color: #fcf3f0;
        }

        .register-link {
            color: #393f81;
            text-decoration: underline; 
        }
  
    </style>

<section style="background-color:rgb(244, 239, 237); padding-top: 30px; padding-bottom: 100px;">


  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-lg-8 col-xl-6">
        <div class="card rounded-3 containerAbi">
          <img src="../../../assets/img/auth/pic5.jpg"
            class="w-100" style="border-top-left-radius: .3rem; border-top-right-radius: .3rem; height: 40vh;"
            alt="Sample photo">
            <br>
            
       <div class="d-flex justify-content-center align-items-center mb-3 pb-1">
  <img src="../../../assets/img/auth/logo-modified.png" style="width: 80px; height: 90px;">
</div>

<br><br>
          <div class="card-body p-4 p-md-5">
            <strong><h3 class="fw-normal mb-3 pb-3" style="margin-top: -100px; font-size: 18px; font-weight: bold !important; text-transform: uppercase;">Register Here</h3></strong>

           <form class="px-md-2" action="" method="post">

  <!-- ✅ Show individual errors (SweetAlert is below) -->
  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger" style="font-size: 14px;">
      <?php foreach ($errors as $err): ?>
        <div><?= htmlspecialchars($err) ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="input-group">
    <label>Firstname</label>
    <input type="text" name="firstName" value="<?= htmlspecialchars($old['firstName'] ?? '') ?>" required>
  </div>

  <div class="input-group">
    <label>Lastname</label>
    <input type="text" name="lastName" value="<?= htmlspecialchars($old['lastName'] ?? '') ?>" required>
  </div>

  <div class="input-group">
    <label>Gender</label>
    <select name="gender" required style="height: 4vh;">
      <option value="" disabled <?= empty($old['gender']) ? 'selected' : '' ?>></option>
      <option value="0" <?= ($old['gender'] ?? '') === '0' ? 'selected' : '' ?>>Male</option>
      <option value="1" <?= ($old['gender'] ?? '') === '1' ? 'selected' : '' ?>>Female</option>
    </select>
  </div>

  <div class="input-group">
    <label>Birthday</label>
    <input type="date" name="birthday" id="birthday" max="9999-12-31" value="<?= htmlspecialchars($old['birthday'] ?? '') ?>" required>
  </div>

  <div class="input-group">
    <label>Email Address</label>
    <input type="email" name="emailAddress" value="<?= htmlspecialchars($old['emailAddress'] ?? '') ?>" required>
  </div>

  <div class="input-group">
    <label>Contact No.</label>
    <input type="text" id="contactNo" name="contactNo" maxlength="11"
           placeholder="e.g., 09171234567"
           pattern="^09\d{9}$"
           value="<?= htmlspecialchars($old['contactNo'] ?? '') ?>" required>
    <span id="contactError" style="color: red; display: none;">Invalid contact number!</span>
  </div>

  <div class="input-group">
    <label>Marital Status</label>
    <select name="maritalStatus" style="height: 4vh;" required>
      <option value="" disabled <?= empty($old['maritalStatus']) ? 'selected' : '' ?>></option>
      <option value="0" <?= ($old['maritalStatus'] ?? '') === '0' ? 'selected' : '' ?>>Single</option>
      <option value="1" <?= ($old['maritalStatus'] ?? '') === '1' ? 'selected' : '' ?>>Married</option>
      <option value="2" <?= ($old['maritalStatus'] ?? '') === '2' ? 'selected' : '' ?>>Widowed</option>
    </select>
  </div>

  <div class="input-group">
    <label>Citizenship</label>
    <input type="text" name="citizenship" value="<?= htmlspecialchars($old['citizenship'] ?? '') ?>" required>
  </div>

  <div class="input-group">
    <label>Location</label>
    <input type="text" name="location" value="<?= htmlspecialchars($old['location'] ?? '') ?>" required>
  </div>

  <div class="input-group">
    <label>Username</label>
    <input type="text" name="username" value="<?= htmlspecialchars($old['username'] ?? '') ?>" required>
  </div>

  <div class="input-group">
  <label>Account Type</label>
  <select name="type" required style="height: 4vh;">
    <option value="" disabled <?= empty($old['type']) ? 'selected' : '' ?>>Select type</option>
    <option value="user" <?= ($old['type'] ?? '') === 'user' ? 'selected' : '' ?>>User</option>
    <option  hidden value="admin" <?= ($old['type'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
  </select>
</div>


<div class="input-group position-relative">
  <label>Password</label>
  <input 
    type="password" 
    id="password" 
    name="password" 
    required
    pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{6,}$"
    title="Password must be at least 6 characters long and contain both letters and numbers"
  />
  <i class="fa-solid fa-eye toggle-password" 
     id="togglePassword" 
     style="position:absolute; right:10px; top:38px; cursor:pointer; color:gray;"></i>
</div>

<small style="color: gray; font-size: 13px;">The password must be alphanumeric and at least 6 characters long.</small>

<div class="input-group position-relative">
  <label>Confirm Your Password</label>
  <input 
    type="password" 
    id="cPassword" 
    name="cPassword" 
    required
  />
  <i class="fa-solid fa-eye toggle-password" 
     id="toggleCPassword" 
     style="position:absolute; right:10px; top:38px; cursor:pointer; color:gray;"></i>
</div>


  <button type="submit" name="submit" class="btn btn-success btn-lg mb-1 submit" style="margin-bottom: 20px !important;">Submit</button>

  <p>Already have an account? <a href="./login.php" class="register-link">Login now</a></p>
</form>

        </div>
      </div>
    </div>
  </div>
</section>

<script>
        <?php if($registration_success): ?>
            Swal.fire({
                icon: 'success',
                title: 'Registration successful!',
                showConfirmButton: false,
                timer: 2500 
            }).then(() => {
                
                window.location = "./login.php";
            });
        <?php endif; ?>
    </script>


<script>
  $('#contact').on('input', function () {
    this.value = this.value.replace(/[^0-9\+]/g, '').slice(0, this.value.startsWith('+63') ? 13 : 11);
  });

  $(document).ready(function () {
  // Validate contact number
  $('#contactNo').on('input', function () {
    const contact = $(this).val();
    const isValid = /^09\d{9}$/.test(contact);

    if (!isValid && contact.length > 0) {
      $('#contactError').show();
    } else {
      $('#contactError').hide();
    }
  });
});



</script>

<?php if (!empty($error)) { ?>
<script>
    Swal.fire({
        icon: 'error',
        title: 'Registration Failed',
        html: '<?php echo implode("<br>", $error); ?>',
        confirmButtonColor: '#d33'
    });
</script>
<?php } ?>

<?php if (!empty($errors)) { ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Registration Failed',
    html: '<?php echo implode("<br>", array_map("htmlspecialchars", $errors)); ?>',
    confirmButtonColor: '#d33'
});
</script>
<?php } ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const togglePassword = document.querySelector('#togglePassword');
  const password = document.querySelector('#password');
  const toggleCPassword = document.querySelector('#toggleCPassword');
  const cPassword = document.querySelector('#cPassword');

  togglePassword.addEventListener('click', () => {
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    togglePassword.classList.toggle('fa-eye');
    togglePassword.classList.toggle('fa-eye-slash');
  });

  toggleCPassword.addEventListener('click', () => {
    const type = cPassword.getAttribute('type') === 'password' ? 'text' : 'password';
    cPassword.setAttribute('type', type);
    toggleCPassword.classList.toggle('fa-eye');
    toggleCPassword.classList.toggle('fa-eye-slash');
  });
});
</script>

<script>
    const today = new Date();
    const year = today.getFullYear() - 18;
    const month = ("0" + (today.getMonth() + 1)).slice(-2);
    const day = ("0" + today.getDate()).slice(-2);
    document.getElementById("birthday").max = `${year}-${month}-${day}`;
</script>

</body>
</html>