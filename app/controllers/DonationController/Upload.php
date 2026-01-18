 <?php
include '../../../../config/connection.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

// CHECK METHOD
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request method");
}

// CHECK INPUTS
if (
    !isset($_POST['method_name']) ||
    !isset($_FILES['qr_image']) ||
    $_FILES['qr_image']['error'] !== 0
) {
    die("Missing or invalid upload data");
}

// ✅ USE THE CORRECT CONNECTION VARIABLE
$method = mysqli_real_escape_string($conn, $_POST['method_name']);

$imageName = $_FILES['qr_image']['name'];
$tmp = $_FILES['qr_image']['tmp_name'];

// CREATE UNIQUE FILENAME
$extension = pathinfo($imageName, PATHINFO_EXTENSION);
$newName = time() . '_' . uniqid() . '.' . $extension;

// CHECK DIRECTORY
$path = "../../../../assets/img/donationImg/";
if (!is_dir($path)) {
    die("Upload folder does not exist");
}

// MOVE FILE
if (!move_uploaded_file($tmp, $path . $newName)) {
    die("Failed to upload image");
}

// INSERT TO DB
$query = "INSERT INTO donation_qr (method_name, qr_image)
          VALUES ('$method', '$newName')";

if (!mysqli_query($conn, $query)) {
    die("Database error: " . mysqli_error($conn));
}

header("Location: donation.php");
exit;
