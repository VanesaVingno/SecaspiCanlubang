<?php
include '../../../config/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $animalId    = $_POST['animalId'] ?? '';
    $species     = $_POST['species'] ?? '';
    $status      = $_POST['status'] ?? '';
    $age         = $_POST['age'] ?? '';
    $birthday    = $_POST['birthday'] ?? '';
    $intakeType  = $_POST['intakeType'] ?? '';
    $intakeDate  = $_POST['intakeDate'] ?? '';
    $conditions  = $_POST['conditions'] ?? '';
    $description = $_POST['description'] ?? '';
    $antiRabies  = $_POST['antiRabies'] ?? '';
    $vaccine     = $_POST['vaccine'] ?? '';
    $neutered    = $_POST['neutered'] ?? '';
    $deticked    = $_POST['deticked'] ?? '';
    $dewormed    = $_POST['dewormed'] ?? '';

    $imagePath = null;
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = "../../../assets/img/uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $target = $uploadDir . $imageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $imagePath = $target;
        }
    }

    if ($imagePath) {
        $query = "UPDATE animal SET 
                    species=?, status=?, age=?, birthday=?, intakeType=?, 
                    intakeDate=?, conditions=?, description=?, antiRabies=?, 
                    vaccine=?, neutered=?, deticked=?, dewormed=?, image=?
                  WHERE animalId=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssssssssssssssi",
            $species, $status, $age, $birthday, $intakeType,
            $intakeDate, $conditions, $description, $antiRabies,
            $vaccine, $neutered, $deticked, $dewormed,
            $imagePath, $animalId
        );
    } else {
        $query = "UPDATE animal SET 
                    species=?, status=?, age=?, birthday=?, intakeType=?, 
                    intakeDate=?, conditions=?, description=?, antiRabies=?, 
                    vaccine=?, neutered=?, deticked=?, dewormed=?
                  WHERE animalId=?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssssssssssssi",
            $species, $status, $age, $birthday, $intakeType,
            $intakeDate, $conditions, $description, $antiRabies,
            $vaccine, $neutered, $deticked, $dewormed,
            $animalId
        );
    }

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
