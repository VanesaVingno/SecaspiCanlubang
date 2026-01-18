<?php
include '../../../config/connection.php';
include '../../../vendor/phpqrcode/qrlib.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $animalName  = $_POST['animalName'];
    $species     = $_POST['species'];
    $gender      = $_POST['gender'];
    $status      = $_POST['status'];
    $age         = $_POST['age'];
    $birthday    = $_POST['birthday'];
    $intakeType  = $_POST['intakeType'];
    $intakeDate  = $_POST['intakeDate'];
    $conditions  = $_POST['conditions'];
    $description = $_POST['description'];
    $antiRabies  = $_POST['antiRabies'];
    $vaccine     = $_POST['vaccine'];
    $neutered    = $_POST['neutered'];
    $deticked    = $_POST['deticked'];
    $dewormed    = $_POST['dewormed'];

    // ✅ Upload Image
    $imagePath = "assets/img/uploads/animals/default.jpg"; // default image
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "../../../assets/img/uploads/animals/";
        if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES['image']['name']);
        $targetFilePath = $targetDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
            $imagePath = "assets/img/uploads/animals/" . $fileName;
        }
    }

    // ✅ Insert animal
    $query = "INSERT INTO animal 
        (animalName, species, gender, status, age, birthday, intakeType, intakeDate, conditions, description, antiRabies, vaccine, neutered, deticked, dewormed, image) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssisssssssssss", $animalName, $species, $gender, $status, $age, $birthday,
        $intakeType, $intakeDate, $conditions, $description, $antiRabies, $vaccine,
        $neutered, $deticked, $dewormed, $imagePath);

    if ($stmt->execute()) {
        $animalId = $stmt->insert_id;

        // ✅ QR generation
        $qrDir = "../../../assets/img/uploads/qr/";
        if (!file_exists($qrDir)) mkdir($qrDir, 0777, true);

        $profileUrl = "https://secaspicanlubang.com/app/controllers/AnimalController/animalProfile.php?animalId=" . urlencode($animalId);
        $qrFile = $qrDir . $animalId . "_QR.png";

        QRcode::png($profileUrl, $qrFile, QR_ECLEVEL_L, 6);

        // ✅ Save QR path to DB
        $qrPath = "assets/img/uploads/qr/" . $animalId . "_QR.png";
        $update = $conn->prepare("UPDATE animal SET qr_code=? WHERE animalId=?");
        $update->bind_param("si", $qrPath, $animalId);
        $update->execute();
    }

    echo "success";
}
?>
