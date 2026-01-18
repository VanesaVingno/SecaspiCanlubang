<?php
include '../../config/connection.php';

// Get DataTables parameters
$start = intval($_POST['start']);
$length = intval($_POST['length']);
$searchValue = $_POST['search']['value'] ?? '';

// Count total records
$totalQuery = "SELECT COUNT(*) AS total FROM animal";
$totalResult = $conn->query($totalQuery);
$totalData = $totalResult->fetch_assoc()['total'];

// Main query with search and ORDER BY newest first
$query = "SELECT * FROM animal WHERE 1 ";
$params = [];
$types = "";

if (!empty($searchValue)) {
    $query .= "AND (animalName LIKE ? OR gender LIKE ? OR status LIKE ?) ";
    $searchParam = "%$searchValue%";
    $params = [$searchParam, $searchParam, $searchParam];
    $types = "sss";
}

// 🟢 order by newest first
$query .= "ORDER BY animalId DESC LIMIT ?, ?";
$params[] = $start;
$params[] = $length;
$types .= "ii";

$stmt = $conn->prepare($query);
if (!empty($types)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Count filtered
$filteredQuery = "SELECT COUNT(*) AS total FROM animal WHERE 1 ";
$filteredParams = [];
$filteredTypes = "";

if (!empty($searchValue)) {
    $filteredQuery .= "AND (animalName LIKE ? OR gender LIKE ? OR status LIKE ?)";
    $filteredParams = [$searchParam, $searchParam, $searchParam];
    $filteredTypes = "sss";
}

$filteredStmt = $conn->prepare($filteredQuery);
if (!empty($filteredTypes)) {
    $filteredStmt->bind_param($filteredTypes, ...$filteredParams);
}
$filteredStmt->execute();
$filteredResult = $filteredStmt->get_result();
$filteredData = $filteredResult->fetch_assoc()['total'];

// Prepare data
$data = [];
while ($row = $result->fetch_assoc()) {
    $row['image'] = !empty($row['image']) 
        ? "../../../../" . $row['image'] 
        : "../../../../assets/img/uploads/animals/default.jpg";

    $row['qrCode'] = !empty($row['qr_code']) 
        ? "../../../../" . $row['qr_code'] 
        : "";

    $data[] = $row;
}

// Response for DataTables
$response = [
    "draw" => intval($_POST['draw']),
    "recordsTotal" => intval($totalData),
    "recordsFiltered" => intval($filteredData),
    "data" => $data
];

echo json_encode($response);
$conn->close();
?>
