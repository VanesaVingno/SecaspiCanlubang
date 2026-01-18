<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once __DIR__ . '/../../../config/connection.php';
require_once __DIR__ . '/../../../vendor/phpqrcode/qrlib.php';

// Directory for QR codes
$qrDir = __DIR__ . '/../../../assets/img/uploads/qr/';

if (!file_exists($qrDir)) {
    mkdir($qrDir, 0777, true);
}

// Get all animals
$query = "SELECT animalId, animalName FROM animal";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $animalId = $row['animalId'];
        $animalName = $row['animalName'];

        $qrData = "https://secaspicanlubang.com/app/controllers/AnimalController/animalProfile.php?animalId=" . $animalId;

        // File path for QR
        $qrFile = $qrDir . $animalId . "_QR.png";

        // Generate QR
        QRcode::png($qrData, $qrFile, QR_ECLEVEL_L, 10);

        echo "✅ QR updated for: {$animalName} (ID: {$animalId})<br>";
    }
} else {
    echo "No animals found.";
}

echo "<br><strong>All old animal QR codes have been updated successfully!</strong>";
?>
