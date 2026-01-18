<?php
include '../../../config/connection.php';

if (!isset($_GET['animalId'])) {
    echo "Animal not found!";
    exit;
}

$animalId = intval($_GET['animalId']);
$query = "SELECT * FROM animal WHERE animalId = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $animalId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    echo "<h1>" . htmlspecialchars($row['animalName']) . "</h1>";
    echo "<img src='../../../" . htmlspecialchars($row['image']) . "' width='200'>";
    echo "<p>Species: " . htmlspecialchars($row['species']) . "</p>";
    echo "<p>Status: " . htmlspecialchars($row['status']) . "</p>";
    echo "<p>Description: " . htmlspecialchars($row['description']) . "</p>";
} else {
    echo "Animal not found!";
}
