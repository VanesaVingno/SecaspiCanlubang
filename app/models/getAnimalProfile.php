<?php
include '../../config/connection.php';

if (isset($_GET['animalId'])) {
    $animalId = intval($_GET['animalId']);

    $sql = "SELECT * FROM animal WHERE animalId = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $animalId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (empty($row['image'])) {
            $row['image'] = 'assets/img/animals/default.jpg';
        }

        echo json_encode($row);
    } else {
        echo json_encode(['error' => 'No animal found']);
    }

    $stmt->close();
} else {
    echo json_encode(['error' => 'Invalid request']);
}

$conn->close();
?>
