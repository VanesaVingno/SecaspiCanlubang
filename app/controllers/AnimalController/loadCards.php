<?php
include '../../../config/connection.php';

$speciesFilter = isset($_GET['species']) ? $_GET['species'] : '';
$statusFilter = isset($_GET['status']) ? $_GET['status'] : '';

$sql = "SELECT * FROM animal WHERE 1";
if (!empty($speciesFilter)) {
    $sql .= " AND species = '$speciesFilter'";
}
if (!empty($statusFilter)) {
    $sql .= " AND status = '$statusFilter'";
}

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $imagePath = !empty($row["image"]) 
            ? "/" . ltrim(htmlspecialchars($row["image"]), '/') 
            : "/assets/img/animals/default-animal.jpg";
    
        echo '<div class="col-6 col-md-4 col-lg-2 mb-4">';
        echo '  <div class="card h-100">';
        echo '      <img src="' . $imagePath . '" class="card-img-top" alt="Animal Image" style="height: 30vh; object-fit: cover;">';
        echo '      <div class="card-body text-center">';
        echo '          <h5 class="card-title mb-2" style="font-weight: bold; font-size: 17px;">' . htmlspecialchars($row["animalName"]) . '</h5>';
        echo '          <p class="card-text mb-1" style="font-size: 15px;">' . ($row["gender"] == "Male" ? 'Male' : 'Female') . '</p>';
        echo '          <p class="card-text"><span class="badge badge-warning">' . htmlspecialchars($row["status"]) . '</span></p>';
        echo '<button class="btn viewDetailsBtn" data-id="' . $row["animalId"] . '">View Details</button>';
        echo '      </div>';
        echo '  </div>';
        echo '</div>';
    }
} else {
    echo "<p class='text-center'>No animals found</p>";
}
$conn->close();
?>

<html>
<head>
   <style>
        .container-fluid {
            font-family: "Poppins", sans-serif;
            justify-content: justify;
        }

        .modal-body {
            text-align: justify;
        }

        .modal-body p,
        .modal-body span {
            text-align: justify;
        }

        @media (min-width: 576px) {
            .modal-content { width: 100%; }
        }

        @media (max-width: 575.98px) {
            .modal-content { width: 100%; }
        }

        @media (min-width: 481px) {
            .modal-content { width: 100%; }
        }

        @media (max-width: 768px) {
            .modal-content { width: 100%; }
        }

        @media (min-width: 769px) {
            .modal-content { width: 100%; }
        }

        @media (max-width: 1024px) {
            .modal-content { width: 100%; }
        }
        .card-body {
    color: black !important;
}

.modal-body, 
.modal-body p, 
.modal-body span, 
.modal-body strong, 
.modal-body h5 {
    color: black !important;
}

.viewDetailsBtn {
   background-color: #E07A5F;
    border-color: #E07A5F!important;
    color: white !important;
    font-weight: 600;
    transition: 0.3s;
}

.viewDetailsBtn:hover {
     background-color: #F5C9B0;
    border-color:#F5C9B0 !important;
}

</style>
</head>
<body>
 
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
     document.getElementById('adoptButton').addEventListener('click', function(event) {
        event.preventDefault(); 
        var href = this.href; 
        
        Swal.fire({
            title: 'Are you sure you want to adopt?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes',
            cancelButtonText: 'No'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = this.href;
            }
        });
    });
</script>

</body>
</html>
