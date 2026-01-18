<?php
header('Content-Type: application/json');
include '../../config/connection.php';
require_once '../../vendor/phpqrcode/qrlib.php';
if (isset($_GET['animalId'])) {
    $animalId = intval($_GET['animalId']);

    $stmt = $conn->prepare("SELECT * FROM animal WHERE animalId = ?");
    if (!$stmt) {
        echo json_encode(['error' => 'SQL prepare failed: ' . $conn->error]);
        exit;
    }

    $stmt->bind_param("i", $animalId);
    if (!$stmt->execute()) {
        echo json_encode(['error' => 'SQL execute failed: ' . $stmt->error]);
        exit;
    }

    $result = $stmt->get_result();
    if (!$result) {
        echo json_encode(['error' => 'Getting result failed: ' . $stmt->error]);
        exit;
    }

    if ($result->num_rows === 0) {
        echo json_encode(['error' => 'No animal found with ID ' . $animalId]);
        exit;
    }

    $row = $result->fetch_assoc();
    $baseUrl = "http://localhost/secaspi"; // For browser use

    // REAL PATH for saving QR image
    $qrDir = $_SERVER['DOCUMENT_ROOT'] . "/secaspi/assets/img/uploads/qr/";

    if (!is_dir($qrDir)) {
        mkdir($qrDir, 0777, true);
    }

    $qrUrl = $baseUrl . "/assets/img/uploads/qr/";
    $profileUrl = $baseUrl . "/app/controllers/AnimalController/viewAnimal.php?animalId=" . $row['animalId'];

    $qrFilePath = $qrDir . "animal_" . $row['animalId'] . ".png";
    $qrFileUrl  = $qrUrl . "animal_" . $row['animalId'] . ".png";

    if (!file_exists($qrFilePath)) {
        QRcode::png($profileUrl, $qrFilePath, QR_ECLEVEL_L, 4);
    }
    $animalDetails = array(
        'image'        => htmlspecialchars($row["image"]),
        'animalName'   => $row["animalName"] ?? 'N/A',
        'species'      => $row["species"] ?? 'N/A',
        'gender'       => $row["gender"] ?? 'N/A',
        'status'       => $row["status"] ?? 'N/A',
        'age'          => $row["age"] ?? 'N/A',
        'birthday'     => ($row["birthday"] != '0000-00-00') ? $row["birthday"] : 'N/A',
        'intakeType'   => $row["intakeType"] ?? 'N/A',
        'intakeDate'   => ($row["intakeDate"] != '0000-00-00') ? $row["intakeDate"] : 'N/A',
        'description'  => $row["description"] ?? 'N/A',
        'condition'   => $row["condition"] ?? 'N/A',
        'antiRabies'   => $row["antiRabies"] ?? 'N/A',
        'vaccine'      => $row["vaccine"] ?? 'N/A',
        'neutered'     => $row["neutered"] ?? 'N/A',
        'deticked'     => $row["deticked"] ?? 'N/A',
        'dewormed'     => $row["dewormed"] ?? 'N/A',
        'qr_code'      => $qrFileUrl
    );

    echo json_encode($animalDetails);

    $stmt->close();
} else {
    echo json_encode(['error' => 'Invalid animalId.']);
}

$conn->close();
