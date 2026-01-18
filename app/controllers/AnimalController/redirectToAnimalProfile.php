<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../AuthController/login.php?redirect=../../views/User/Animals/animalProfileV2.php");
    exit();
}

header("Location: ../../views/User/Animals/animalProfileV2.php");
exit();
