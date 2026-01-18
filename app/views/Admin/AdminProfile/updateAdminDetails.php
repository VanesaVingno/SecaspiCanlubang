<?php
include '../../../../config/connection.php';
include '../Dashboard/dashboardAdmin.php';

if (!isset($_SESSION['userId'])) {
    header("location:../../../controllers/AuthController/login.php");
    exit();
}

$userId = $_SESSION['userId'];

$query = "SELECT * FROM users WHERE userId = '$userId'";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    die('User data not found.');
}

$row = mysqli_fetch_assoc($result);

$firstName     = $row['firstName'];
$lastName      = $row['lastName'];
$username      = $row['username'];
$gender        = $row['gender'];
$birthday      = $row['birthday'];
$emailAddress  = $row['emailAddress'];
$contactNo     = $row['contactNo'];
$maritalStatus = $row['maritalStatus'];
$citizenship   = $row['citizenship'];
$location      = $row['location'];

$profileImage = !empty($row['profileImage'])
    ? "../../../../assets/img/uploads/profile/".$row['profileImage'].'?t='.time()
    : "../../../../assets/img/default-avatar.png";


$checkedMale   = ($gender == 0) ? 'checked' : '';
$checkedFemale = ($gender == 1) ? 'checked' : '';

$checkedSingle  = ($maritalStatus == 0) ? 'checked' : '';
$checkedMarried = ($maritalStatus == 1) ? 'checked' : '';
$checkedWidowed = ($maritalStatus == 2) ? 'checked' : '';
?>
<style>
.profile-card, .info-card {
    background: #fff;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.profile-img {
    width:160px;
    height:160px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #e3896b;
}

.role-text {
    font-size: 14px;
    color: #888;
    margin-top: 10px;
}

.info-row {
    display: flex;
    margin-bottom: 12px;
}

.info-row strong {
    width: 140px;
    color: #666;
}

.update-btn {
    margin-top: 20px;
}
</style>

<div class="container py-5">
    <div class="row g-4">

        <!-- LEFT CARD -->
        <div class="col-md-4">
            <div class="profile-card text-center">
                <img src="<?php echo $profileImage; ?>" class="profile-img mb-3">
                <div class="role-text">Super Admin</div>
            </div>
        </div>

        <!-- RIGHT CARD -->
        <div class="col-md-8">
            <div class="info-card">

                <div class="info-row">
                    <strong>Name:</strong>
                    <span><?php echo $firstName . ' ' . $lastName; ?></span>
                </div>

                <div class="info-row">
                    <strong>Email:</strong>
                    <span><?php echo $emailAddress; ?></span>
                </div>

                <div class="info-row">
                    <strong>Contact:</strong>
                    <span><?php echo $contactNo; ?></span>
                </div>

                <div class="info-row">
                    <strong>Gender:</strong>
                    <span><?php echo ($gender == 1 ? 'Female' : 'Male'); ?></span>
                </div>

                <div class="info-row">
                    <strong>Birthday:</strong>
                    <span><?php echo date('F j, Y', strtotime($birthday)); ?></span>
                </div>

                <div class="info-row">
                    <strong>Marital Status:</strong>
                    <span>
                        <?php
                        echo ($maritalStatus == 0 ? 'Single' :
                             ($maritalStatus == 1 ? 'Married' : 'Widowed'));
                        ?>
                    </span>
                </div>

                <div class="info-row">
                    <strong>Citizenship:</strong>
                    <span><?php echo $citizenship; ?></span>
                </div>

                <div class="info-row">
                    <strong>Location:</strong>
                    <span><?php echo $location; ?></span>
                </div>

                <button class="btn btn-primary update-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#updateModal">
                    <i class="fas fa-edit"></i> Update Profile
                </button>

            </div>
        </div>

    </div>
</div>


<div class="modal fade" id="updateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header" style="background:#e3896b;color:white;">
                <h5 class="modal-title">Update Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <form action="../../../controllers/AdminController/updateAdminProfile.php"
                      method="POST" enctype="multipart/form-data">

                    <label><b>Profile Image</b></label><br>
                    <img src="<?php echo $profileImage; ?>" id="imgPreview"
                         class="profile-img mb-2"><br>

                    <input type="file" name="profileImage" class="form-control"
                           onchange="previewImage(event)"><br>

                    <label>First Name</label>
                    <input type="text" class="form-control"
                           value="<?php echo $firstName; ?>" readonly><br>

                    <label>Last Name</label>
                    <input type="text" class="form-control"
                           value="<?php echo $lastName; ?>" readonly><br>
                    <label>Gender</label><br>
                    <input type="radio" name="gender" value="0" <?php echo $checkedMale; ?>> Male
                    <input type="radio" name="gender" value="1" <?php echo $checkedFemale; ?>> Female<br><br>
                    <label>Birthday</label>
                    <input type="date" name="birthday" class="form-control"
                           value="<?php echo $birthday; ?>"><br>
                    <label>Email</label>
                    <input type="email" name="emailAddress" class="form-control"
                           value="<?php echo $emailAddress; ?>"><br>
                    <label>Contact No</label>
                    <input type="text" name="contactNo" class="form-control"
                           value="<?php echo $contactNo; ?>"><br>
                    <label>Marital Status</label><br>
                    <input type="radio" name="maritalStatus" value="0" <?php echo $checkedSingle; ?>> Single
                    <input type="radio" name="maritalStatus" value="1" <?php echo $checkedMarried; ?>> Married
                    <input type="radio" name="maritalStatus" value="2" <?php echo $checkedWidowed; ?>> Widowed<br><br>
                    <label>Citizenship</label>
                    <input type="text" name="citizenship" class="form-control"
                           value="<?php echo $citizenship; ?>"><br>

                    <label>Location</label>
                    <input type="text" name="location" class="form-control"
                           value="<?php echo $location; ?>"><br>

                    <button type="submit" name="update" class="btn btn-primary w-100">
                        Save Changes
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>
<script>
function previewImage(e){
    const reader = new FileReader();
    reader.onload = () => {
        document.getElementById('imgPreview').src = reader.result;
    }
    reader.readAsDataURL(e.target.files[0]);
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

