<?php
session_start();
include '../../../config/connection.php';

if (!isset($_SESSION['userId'])) {
    header("location:../../../controllers/AuthController/login.php");
    exit();
}

$userId = $_SESSION['userId'];

if (isset($_POST['update'])) {

    $gender        = $_POST['gender'];
    $birthday      = $_POST['birthday'];
    $emailAddress  = $_POST['emailAddress'];
    $contactNo     = $_POST['contactNo'];
    $maritalStatus = $_POST['maritalStatus'];
    $citizenship   = $_POST['citizenship'];
    $location      = $_POST['location'];

    $profileImageName = null;

    if (isset($_FILES['profileImage']) && $_FILES['profileImage']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['profileImage']['tmp_name'];
        $fileName    = $_FILES['profileImage']['name'];
        $fileExt     = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedExts = ['jpg','jpeg','png','gif'];
        if (in_array($fileExt, $allowedExts)) {
            $newFileName = uniqid('profile_', true) . '.' . $fileExt;
            $uploadDir = '../../../assets/img/uploads/profile/'; 
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true); 
            }
            $destPath = $uploadDir . $newFileName;
            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $profileImageName = $newFileName;
            } else {
                echo "<script>alert('Error uploading image.');window.location='../../views/Admin/AdminProfile/updateAdminDetails.php';</script>";
                exit();
            }
        } else {
            echo "<script>alert('Invalid file type. Only JPG, PNG, GIF allowed.');window.location='../../views/Admin/AdminProfile/updateAdminDetails.php';</script>";
            exit();
        }
    }

    if ($profileImageName) {
        $sql = "UPDATE users SET 
                    gender='$gender',
                    birthday='$birthday',
                    emailAddress='$emailAddress',
                    contactNo='$contactNo',
                    maritalStatus='$maritalStatus',
                    citizenship='$citizenship',
                    location='$location',
                    profileImage='$profileImageName'
                WHERE userId='$userId'";
    } else {
        $sql = "UPDATE users SET 
                    gender='$gender',
                    birthday='$birthday',
                    emailAddress='$emailAddress',
                    contactNo='$contactNo',
                    maritalStatus='$maritalStatus',
                    citizenship='$citizenship',
                    location='$location'
                WHERE userId='$userId'";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>
            alert('Profile updated successfully!');
            window.location='../../views/Admin/AdminProfile/updateAdminDetails.php';
        </script>";
    } else {
        echo "<script>
            alert('Error updating profile: ".mysqli_error($conn)."');
            window.location='../../views/Admin/AdminProfile/updateAdminDetails.php';
        </script>";
    }
}
?>
