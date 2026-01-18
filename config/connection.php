<?php
date_default_timezone_set('Asia/Manila');
$server = "localhost";
$username = "u357122867_secaspi2026";
$password = "Secaspi@2026";
$database = "u357122867_Secaspidb";

$conn = mysqli_connect($server, $username, $password, $database);
if (!$conn){
    die("Error". mysqli_connect_error());
}

?>
