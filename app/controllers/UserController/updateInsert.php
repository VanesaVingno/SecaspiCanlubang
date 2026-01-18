<?php
include '../../../config/connection.php';
session_start();

header('Content-Type: application/json'); // ✅ ilagay agad sa taas

if (isset($_POST['update'])) {
    $userId = $_POST['userId'];
    $gender = $_POST['gender'];
    $birthday = $_POST['birthday'];
    $email = $_POST['emailAddress'];
    $contact = $_POST['contactNo'];
    $maritalStatus = $_POST['maritalStatus'];
    $citizenship = $_POST['citizenship'];
    $location = $_POST['location'];

    $profileImage = null;

    // ✅ Handle profile image upload
    if (!empty($_FILES['profileImage']['name'])) {
        $targetDir = "../../../assets/img/uploads/";
        $fileName = time() . "_" . basename($_FILES["profileImage"]["name"]);
        $targetFilePath = $targetDir . $fileName;

        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg','jpeg','png','gif'];

        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["profileImage"]["tmp_name"], $targetFilePath)) {
                $profileImage = $fileName;

                $getOld = mysqli_query($conn, "SELECT profileImage FROM users WHERE userId='$userId'");
                if ($getOld && $oldRow = mysqli_fetch_assoc($getOld)) {
                    if (!empty($oldRow['profileImage']) && $oldRow['profileImage'] !== 'user.png') {
                        @unlink($targetDir . $oldRow['profileImage']);
                    }
                }
            }
        }
    }

    // ✅ Build query
    if ($profileImage) {
        $query = "UPDATE users 
                  SET gender='$gender', birthday='$birthday', emailAddress='$email',
                      contactNo='$contact', maritalStatus='$maritalStatus',
                      citizenship='$citizenship', location='$location',
                      profileImage='$profileImage'
                  WHERE userId='$userId'";
    } else {
        $query = "UPDATE users 
                  SET gender='$gender', birthday='$birthday', emailAddress='$email',
                      contactNo='$contact', maritalStatus='$maritalStatus',
                      citizenship='$citizenship', location='$location'
                  WHERE userId='$userId'";
    }

    // ✅ Execute update
    if (mysqli_query($conn, $query)) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Profile updated successfully',
            'profileImage' => $profileImage ?? null
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);
    }
    exit;
}


echo json_encode([
    'status' => 'error',
    'message' => 'Invalid request'
]);
exit;
