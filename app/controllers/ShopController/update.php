<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../../../config/connection.php';

$id = mysqli_real_escape_string($conn, $_POST['id']);
$name = mysqli_real_escape_string($conn, $_POST['name']);
$description = mysqli_real_escape_string($conn, $_POST['description']);
$link = mysqli_real_escape_string($conn, $_POST['link']);

$folder = __DIR__ . "/../../../assets/img/shop/";

// Get old images
$res = mysqli_query($conn, "SELECT images FROM shop_products WHERE id='$id'");
$row = mysqli_fetch_assoc($res);
$old_images = json_decode($row['images'], true);

// Handle new images if uploaded
$image_names = $old_images;
if(!empty($_FILES['images']['tmp_name'][0])){
    foreach($old_images as $img) @unlink($folder.$img);
    $image_names = [];
    foreach ($_FILES['images']['tmp_name'] as $index => $tmp) {
        $img_name = time().'_'.$index.'_'.basename($_FILES['images']['name'][$index]);
        if(move_uploaded_file($tmp, $folder.$img_name)) $image_names[] = $img_name;
    }
}

$images_json = json_encode($image_names);

mysqli_query($conn, "UPDATE shop_products SET name='$name', description='$description', images='$images_json', link='$link' WHERE id='$id'");

header("Location: ../../views/Admin/Shop/shop.php");
exit();
