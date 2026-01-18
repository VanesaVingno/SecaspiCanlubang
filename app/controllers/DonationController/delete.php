<?php 
include '../../../config/connection.php';

$id = $_GET['id'];

// Kunin yung image filename
$get = mysqli_query($conn,"SELECT image FROM donation_qr WHERE id='$id'");
$row = mysqli_fetch_assoc($get);

// Delete image file
if(file_exists("../../../../assets/img/donation/".$row['image'])) {
    unlink("../../../../assets/img/donation/".$row['image']);
}

// Delete record sa database
$delete_success = mysqli_query($conn,"DELETE FROM donation_qr WHERE id='$id'");

// Redirect with status parameter para sa SweetAlert
if($delete_success) {
    header("Location: ../../views/Admin/Donation/donation.php?status=deleted");
    exit();
} else {
    die("Error deleting QR: " . mysqli_error($conn));
}
