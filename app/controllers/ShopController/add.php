<?php
include '../../../config/connection.php';

$name = mysqli_real_escape_string($conn, $_POST['name']);
$description = mysqli_real_escape_string($conn, $_POST['description']);
$link = mysqli_real_escape_string($conn, $_POST['link']);

$image_names = [];
$folder = __DIR__ . "/../../../assets/img/shop/";

if(!is_dir($folder)) mkdir($folder, 0755, true);

if(isset($_FILES['images']['tmp_name']) && count($_FILES['images']['tmp_name']) > 0){
    foreach($_FILES['images']['tmp_name'] as $index => $tmp){
        if($tmp){
            $img_name = time().'_'.$index.'_'.basename($_FILES['images']['name'][$index]);
            if(move_uploaded_file($tmp, $folder.$img_name)){
                $image_names[] = $img_name;
            }
        }
    }
}

$images_json = json_encode($image_names);

$sql = "INSERT INTO shop_products (name, description, images, link) VALUES ('$name','$description','$images_json','$link')";

if(mysqli_query($conn, $sql)){
    header("Location: ../../views/Admin/Shop/shop.php");
    exit();
} else {
    die("Error: ".mysqli_error($conn));
}
