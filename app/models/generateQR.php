<?php
include '../../config/connection.php';
include '../../vendor/phpqrcode/qrlib.php'; 

if (!isset($_GET['animalId'])) {
    die("No animal ID provided.");
}

$animalId = intval($_GET['animalId']);


$query = "SELECT animalName FROM animal WHERE animalId = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $animalId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Animal not found.");
}

$animal = $result->fetch_assoc();


$profileUrl = "https://secaspicanlubang.com/animalProfile.php?animalId=" . $animalId;


$qrDir = "../../assets/img/uploads/qr/";
if (!file_exists($qrDir)) {
    mkdir($qrDir, 0777, true);
}


$qrFile = $qrDir . $animalId . "_QR.png";


if (!file_exists($qrFile)) {
    QRcode::png($profileUrl, $qrFile, QR_ECLEVEL_L, 6);
}


header('Content-Type: image/png');
readfile($qrFile);
exit;
