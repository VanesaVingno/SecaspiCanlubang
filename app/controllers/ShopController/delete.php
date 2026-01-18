<?php
include '../../../config/connection.php';

$id = $_GET['id'];

// get images
$res = mysqli_query($conn, "SELECT images FROM shop_products WHERE id='$id'");
$row = mysqli_fetch_assoc($res);
$images = json_decode($row['images'], true);

// delete files
$folder = __DIR__ . "/../../../assets/img/shop/";
foreach($images as $img){
    @unlink($folder.$img);
}

// delete record
mysqli_query($conn, "DELETE FROM shop_products WHERE id='$id'");

header("Location: ../../views/Admin/Shop/shop.php");
exit();
