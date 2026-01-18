<?php
include '../../config/connection.php';

$start = $_POST['start'];
$length = $_POST['length'];
$searchValue = $_POST['search']['value'];

$totalQuery = "SELECT COUNT(*) AS total FROM adoption";
$totalResult = $conn->query($totalQuery);
$totalData = $totalResult->fetch_assoc()['total'];

$query = "
    SELECT adoption.*, animal.image 
    FROM adoption 
    INNER JOIN animal ON adoption.animalName = animal.animalName 
    WHERE 
        adoption.applicationDate LIKE '%$searchValue%' OR
        adoption.name LIKE '%$searchValue%' OR 
        adoption.animalName LIKE '%$searchValue%' OR
        adoption.location LIKE '%$searchValue%'
    LIMIT $start, $length";

$result = $conn->query($query);

$filteredQuery = "
    SELECT COUNT(*) AS total 
    FROM adoption 
    INNER JOIN animal ON adoption.animalName = animal.animalName 
    WHERE 
        animal.image LIKE '%$searchValue%' OR 
        adoption.applicationDate LIKE '%$searchValue%' OR 
        adoption.name LIKE '%$searchValue%' OR 
        adoption.animalName LIKE '%$searchValue%' OR 
        adoption.location LIKE '%$searchValue%' OR 
        adoption.contactNo LIKE '%$searchValue%' OR 
        adoption.age LIKE '%$searchValue%'";
$filteredResult = $conn->query($filteredQuery);
$filteredData = $filteredResult->fetch_assoc()['total'];

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

$response = [
    "draw" => intval($_POST['draw']),
    "recordsTotal" => intval($totalData),
    "recordsFiltered" => intval($filteredData),
    "data" => $data
];

echo json_encode($response);

$conn->close();
?>
