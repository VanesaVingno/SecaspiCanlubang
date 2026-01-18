<?php
include '../../../config/connection.php';

$method = mysqli_real_escape_string($conn, $_POST['method']);
$image  = $_FILES['qr_image']['name'];
$tmp    = $_FILES['qr_image']['tmp_name'];

// Generate unique filename
$image_name = time() . '_' . basename($image);

// Use relative path to assets folder
$folder = __DIR__ . "/../../../assets/img/donation/";

// Create folder if it doesn't exist
if(!is_dir($folder)) {
    if(!mkdir($folder, 0755, true)) {
        die("Failed to create folder: $folder. Check permissions.");
    }
}

// Move uploaded file
if(move_uploaded_file($tmp, $folder . $image_name)) {
    $insert_success = mysqli_query($conn,
        "INSERT INTO donation_qr (method,image,status)
        VALUES ('$method','$image_name',1)"
    );

    // SweetAlert: add status param
    if($insert_success) {
        header("Location: ../../views/Admin/Donation/donation.php?status=added");
        exit();
    } else {
        die("Error: " . mysqli_error($conn));
    }

} else {
    die("Failed to upload QR image. Check folder permissions and path: $folder");
}
