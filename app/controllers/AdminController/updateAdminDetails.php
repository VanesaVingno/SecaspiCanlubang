<?php
session_start();
include '../../../config/connection.php';
include '../../../dashboardAdmin.php';

if (!isset($_SESSION['userId'])) {
    header('location: ../AuthController/login.php');
    exit();
}

$userId = $_SESSION['userId'];

$query = "SELECT * FROM users WHERE userId = '$userId'";
$result = mysqli_query($conn, $query);

if (!$result) {
    die('Query failed: ' . mysqli_error($conn));
}

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    $firstName = $row['firstName'];
    $lastName = $row['lastName'];
    $gender = $row['gender'];
    $birthday = $row['birthday'];
    $emailAddress = $row['emailAddress'];
    $contactNo = $row['contactNo'];
    $maritalStatus = $row['maritalStatus'];
    $citizenship = $row['citizenship'];
    $location = $row['location'];
    $profileImage = $row['profileImage'];

    $checkedMale = ($gender == 0) ? 'checked' : '';
    $checkedFemale = ($gender == 1) ? 'checked' : '';

    $checkedSingle = ($maritalStatus == 0) ? 'checked' : '';
    $checkedMarried = ($maritalStatus == 1) ? 'checked' : '';
    $checkedWidowed = ($maritalStatus == 2) ? 'checked' : '';
} else {
    die('User data not found.');
}
mysqli_free_result($result);
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Profile</title>
  <link href="../../../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="../../../assets/css/sb-admin-2.min.css" rel="stylesheet">
  <style>
    .container { padding: 30px 15px; }
    .card { margin-bottom: 20px; }
    .modal-header { background-color: #e3896b; color: white; }
  </style>
</head>
<body>
<section>
  <div class="container py-5">
    <div class="row">

      <div class="col-lg-4">
        <div class="card mb-4">
          <div class="card-body text-center">
            <img src="../../../assets/img/uploads/profile_pictures/<?php echo $profileImage ?: 'default.png'; ?>"
                 alt="avatar" class="rounded-circle img-fluid" style="width: 150px;">
            <h5 class="my-3"><?php echo $firstName . ' ' . $lastName; ?></h5>
            <p class="text-muted mb-1"><?php echo $row['username']; ?></p>
            <p class="text-muted mb-4"><?php echo $location; ?></p>
          </div>
        </div>
        <div class="card mb-4 mb-lg-0">
          <div class="card-body p-0">
            <ul class="list-group list-group-flush rounded-3">
              <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                <i class="fa fa-phone" style="font-size:20px"></i>
                <p class="mb-0"><?php echo $contactNo; ?></p>
              </li>
              <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                <i class="fa fa-envelope" style="font-size:20px"></i>
                <p class="mb-0"><?php echo $emailAddress; ?></p>
              </li>
            </ul>
          </div>
        </div>
      </div>

      <div class="col-lg-8">
        <div class="card mb-4">
          <div class="card-body">
            <div class="row">
              <div class="col-sm-3"><p class="mb-0">Full Name</p></div>
              <div class="col-sm-9"><p class="text-muted mb-0"><?php echo $firstName . ' ' . $lastName; ?></p></div>
            </div>
            <hr>
            <div class="row">
              <div class="col-sm-3"><p class="mb-0">Gender</p></div>
              <div class="col-sm-9">
                <p class="text-muted mb-0"><?php echo ($gender == 1) ? 'Female' : 'Male'; ?></p>
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="col-sm-3"><p class="mb-0">Birthday</p></div>
              <div class="col-sm-9">
                <p class="text-muted mb-0"><?php echo date('F j, Y', strtotime($birthday)); ?></p>
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="col-sm-3"><p class="mb-0">Marital Status</p></div>
              <div class="col-sm-9">
                <p class="text-muted mb-0">
                  <?php
                    if ($maritalStatus == 0) echo "Single";
                    elseif ($maritalStatus == 1) echo "Married";
                    elseif ($maritalStatus == 2) echo "Widowed";
                    else echo "Unknown";
                  ?>
                </p>
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="col-sm-3"><p class="mb-0">Citizenship</p></div>
              <div class="col-sm-9"><p class="text-muted mb-0"><?php echo $citizenship; ?></p></div>
            </div>
            <hr>
            <div class="row">
              <div class="col-sm-3"><p class="mb-0">Location</p></div>
              <div class="col-sm-9"><p class="text-muted mb-0"><?php echo $location; ?></p></div>
            </div>
          </div>
        </div>

        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#updateModal">
          <i class="fas fa-edit"></i> Update Profile
        </button>
      </div>
    </div>
  </div>
</section>

<!-- Modal -->
<div class="modal fade" id="updateModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Update Profile</h5>
        <button type="button" class="btn btn-icon" data-bs-dismiss="modal" aria-label="Close">
          <i class="fa fa-times" aria-hidden="true" style="color: white;"></i>
        </button>
      </div>
      <div class="modal-body">
        <form action="/updateAdminInsert.php" method="POST" enctype="multipart/form-data">
          <label><strong>Profile Picture</strong></label>
          <input type="file" name="profileImage" class="form-control"><br>

          <label><strong>First Name</strong></label>
          <input type="text" name="firstName" class="form-control" value="<?php echo $firstName; ?>"><br>

          <label><strong>Last Name</strong></label>
          <input type="text" name="lastName" class="form-control" value="<?php echo $lastName; ?>"><br>

          <label><strong>Gender</strong></label><br>
          <input type="radio" name="gender" value="0" <?php echo $checkedMale; ?>> Male
          <input type="radio" name="gender" value="1" <?php echo $checkedFemale; ?>> Female<br><br>

          <label><strong>Birthday</strong></label>
          <input type="date" name="birthday" class="form-control" value="<?php echo $birthday; ?>"><br>

          <label><strong>Email Address</strong></label>
          <input type="email" name="emailAddress" class="form-control" value="<?php echo $emailAddress; ?>"><br>

          <label><strong>Contact No</strong></label>
          <input type="text" name="contactNo" class="form-control" value="<?php echo $contactNo; ?>"><br>

          <label><strong>Marital Status</strong></label><br>
          <input type="radio" name="maritalStatus" value="0" <?php echo $checkedSingle; ?>> Single
          <input type="radio" name="maritalStatus" value="1" <?php echo $checkedMarried; ?>> Married
          <input type="radio" name="maritalStatus" value="2" <?php echo $checkedWidowed; ?>> Widowed<br><br>

          <label><strong>Citizenship</strong></label>
          <input type="text" name="citizenship" class="form-control" value="<?php echo $citizenship; ?>"><br>

          <label><strong>Location</strong></label>
          <input type="text" name="location" class="form-control" value="<?php echo $location; ?>">

          <div class="center-btn mt-3">
            <button type="submit" name="update" class="btn btn-primary" 
                    style="background-color: #e3896b !important; border-color: #e3896b !important;">
              Update
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
