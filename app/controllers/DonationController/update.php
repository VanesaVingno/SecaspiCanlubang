<?php

include '../../../config/connection.php';

$id = $_POST['id'];
$image = $_FILES['qr_image']['name'];
$tmp = $_FILES['qr_image']['tmp_name'];

$folder = __DIR__ . "/../../../assets/img/donation/";
move_uploaded_file($tmp, $folder.$image);

mysqli_query($conn,
  "UPDATE donation_qr SET image='$image' WHERE id='$id'"
);

header("Location: ../../views/Admin/Donation/donation.php");
