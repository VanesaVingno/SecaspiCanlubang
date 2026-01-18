<?php 
    include '../../../../config/connection.php';
    include '../Homepage/dashboardV1.php';

    $firstName = '';
    $lastName = '';

    $userId = $_SESSION['userId'];
    $query = "SELECT firstName, lastName FROM users WHERE userId = ?";
    $stmt = mysqli_prepare($conn, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $userId);
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_bind_result($stmt, $firstName, $lastName);
            mysqli_stmt_fetch($stmt);
        } else {
            echo "Error executing SQL statement: " . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "Error preparing SQL statement: " . mysqli_error($conn);
    }
?>


<!--<!DOCTYPE html>-->
<!--<html lang="en">-->
<!--<head>-->
<!--    <meta charset="UTF-8">-->
<!--    <meta http-equiv="X-UA-Compatible" content="IE=edge">-->
<!--    <meta name="viewport" content="width=device-width, initial-scale=1.0">-->
<!--    <title>Animal Profile</title>-->
<!--    <link href="../../../../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">-->
<!--    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">-->
<!--    <link href="../../../../assets/css/sb-admin-2.css" rel="stylesheet"> -->
<!--    <link href="../../../../assets/css/style.css" rel="stylesheet">-->
  <style>
    .scrollable-container {
    overflow-y: auto;
    margin-top: 10px;
    max-height: 85vh;
    margin: 0px;
}
.scrollable-container::-webkit-scrollbar {
    display: none;
}

/* Responsive Card Grid */
@media (min-width: 992px) {
    .animalCard .cardG .col-lg-3 {
        flex: 0 0 calc(20% - 1rem);
        max-width: calc(20% - 1rem);
    }
}
.cards {
    padding-left: 20px;
    max-width: 100%;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}
#dogCardsRow, #catCardsRow {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px; 
    padding-top: 5px;
}

/* Responsive card layout per screen width */
@media (min-width: 576px) {
    .cards { flex: 0 1 calc(50% - 30px); }
}
@media (min-width: 768px) {
    .cards { flex: 0 1 calc(33.33% - 30px); }
}
@media (min-width: 1200px) {
    .cards { flex: 0 1 calc(25% - 30px); }
}
.cards {
    flex: 0 1 calc(20% - 20px);
    max-width: calc(20% - 20px);
    padding-left: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

/* Sidebar */
   .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 225px;
      height: 100vh;
    background: #CC7B60;
      z-index: 1050; 
      overflow-y: auto;
      transition: all 0.3s ease;
    }


.sidebar.collapsed {
    width: 80px;
    transition: all 0.3s ease;
}

/* Content wrapper */
#content-wrapper {
    margin-left: 225px;
    padding: 20px;
    min-height: 100vh;
    margin-top: 80px;
    overflow-y: auto;
    transition: all 0.3s ease;
}

/* When sidebar collapses */
.sidebar.collapsed ~ #content-wrapper {
    margin-left: 80px;
    transition: all 0.3s ease;
}


/* Topbar */
.topbar {
    position: fixed;
    top: 0;
    right: 0;
    height: 70px;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    padding: 0 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    z-index: 1000;
    left: 0 !important;
}

/* Buttons */
.nav-switch {
    display: flex;
    gap: 10px;
    margin: 20px;
    flex-wrap: wrap;
}
.nav-switch button {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    background:  #F5C9B0 ;
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    flex: 1 1 auto;
    text-align: center;
}
.nav-switch button:hover,
.nav-switch button.active {
    background:#E07A5F;
}

/* Status dropdown */
.status-dropdown {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    background: #E07A5F;
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    max-width: 220px;
}
.status-dropdown:hover,
.status-dropdown:active {
    background: #F5C9B0;
}

/* Adopt Button */
#adoptButton {
    background-color: #E07A5F !important;
    border-color: #E07A5F !important;
    color: white !important;
    font-weight: 600;
    transition: 0.3s;
    padding: 10px 24px;
    border-radius: 8px;
}
#adoptButton:hover {
    background-color:#F5C9B0 !important; 
    border-color: #F5C9B0 !important;
}

/* Modal Header */
.modal-header {
    background-color: #E07A5F;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
}
.modal-header .modal-title {
    color: #ffffff !important; 
    font-weight: 600;
}
.modal-header .close span {
    color: #ffffff !important;
    font-size: 1.5rem;
}

/* Confirmation Buttons */
.btn-confirm {
    background-color: #36b9cc;
    color: #fff;
    font-weight: 600;
    padding: 8px 20px;
    border-radius: 6px;
    border: none;
}
.btn-confirm:hover { background-color: #2c9faf; }
.btn-cancel {
    background-color: #e74a3b;
    color: #fff;
    font-weight: 600;
    padding: 8px 20px;
    border-radius: 6px;
    border: none;
}
.btn-cancel:hover { background-color: #c0392b; }

/* SweetAlert buttons */
.swal2-actions .btn { margin: 0 8px; }

/* Mobile Responsive Fixes */
@media (max-width: 768px) {
    /* Sidebar stack */
    .sidebar {
        position: relative;
        width: 100% !important;
        height: auto;
    }
    #content-wrapper {
        margin-left: 0 !important;
        height: auto;
        overflow-y: visible;
    }

    /* Stack filters vertically */
    .filter-container {
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
        margin-top: 10px;
    }

    .nav-switch {
        justify-content: space-around;
        flex-wrap: wrap;
        width: 100%;
    }

    .nav-switch button {
        flex: 1 1 45%;
        font-size: 14px;
        padding: 8px 12px;
    }

    .status-dropdown {
        width: 100%;
        max-width: none;
        font-size: 14px;
        padding: 8px 12px;
    }

    /* Adopt button full width on mobile modal */
    #adoptButton {
        width: 100%;
        font-size: 16px;
        padding: 12px 0;
    }

    /* Modal padding adjustment */
    .modal-body .row > div {
        margin-bottom: 15px;
    }
}
</style>
<!--</head>-->
<!--<body id="page-top">-->
 <div class="filter-container d-flex justify-content-between align-items-center mb-3 px-4">
    <div class="nav-switch">
        <button id="showDogs" class="active">Dog List</button>
        <button id="showCats">Cat List</button>
    </div>

    <select id="statusFilter" class="status-dropdown">
        <option value="">All Status</option>
        <option value="Adoptable">Adoptable</option>
        <option value="In foster">In foster</option>
        <option value="Pending">Pending</option>
        <option value="Adopted">Adopted</option>
        <option value="Medical Hold">Medical Hold</option>
        <option value="Escaped/Lost">Escaped/Lost</option>
        <option value="Pending Adoption">Pending Adoption</option>
        <option value="Pending Transfer">Pending Transfer</option>
    </select>
</div>

                <div id="animalCardsContainer" class="row justify-content-center px-4" style="width: 100%;"></div>

        </div>
    </div>

<div class="modal fade" id="animalModal" tabindex="-1" role="dialog" aria-labelledby="animalModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="animalModalLabel">
   Help them find a new home!
</h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <div class="container-fluid">
          <div class="row">
            <!-- Image -->
            <div class="col-md-4 text-center">
              <img src="" id="animalImage" class="img-fluid rounded mb-3" alt="Animal Image" style="max-height: 300px; width: 100%; object-fit: contain;">
            </div>
            <!-- Details -->
            <div class="col-md-4">
              <h5>Animal Details</h5>
              <p><strong>Name:</strong> <span id="animalName"></span></p>
              <p><strong>Species:</strong> <span id="animalSpecies"></span></p>
              <p><strong>Gender:</strong> <span id="animalGender"></span></p>
              <p><strong>Status:</strong> <span id="animalStatus"></span></p>
              <p><strong>Age:</strong> <span id="animalAge"></span></p>
              <p><strong>Birthday:</strong> <span id="animalBirthday"></span></p>
              <p><strong>Intake Type:</strong> <span id="animalIntakeType"></span></p>
              <p><strong>Intake Date:</strong> <span id="animalIntakeDate"></span></p>
              <p><strong>Description:</strong> <span id="animalDescription"></span></p>
            </div>
            <!-- Medical -->
            <div class="col-md-4">
              <h5>Medical Info</h5>
              <p><strong>Condition:</strong> <span id="animalCondition"></span></p>
              <p><strong>Anti Rabies:</strong> <span id="animalAntiRabies"></span></p>
              <p><strong>5-in-1 Vaccine:</strong> <span id="animalVaccine"></span></p>
              <p><strong>Neutered:</strong> <span id="animalNeutered"></span></p>
              <p><strong>Deticked:</strong> <span id="animalDeticked"></span></p>
              <p><strong>Dewormed:</strong> <span id="animalDewormed"></span></p>
            </div>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <a href="../Adoption/adopt.php" id="adoptButton" class="btn btn-primary text-white fw-bold">Adopt Now</a>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<!--<script src="../../../../vendor/jquery/jquery.min.js"></script>-->
<!--<script src="../../../../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>-->
<!--<script src="../../../../vendor/jquery-easing/jquery.easing.min.js"></script>-->
<!--<script src="../../../../assets/js/sb-admin-2.min.js"></script>-->

<script>
$(document).ready(function () {
    function loadAnimalCards(species, status) {
        if (species === 'Dog') {
            $.ajax({
                url: '../../../controllers/AnimalController/loadCards.php',
                type: 'GET',
                data: { species: 'Dog', status: status },
                success: function (response) {
                    $('#dogCardsRow').html(response);
                    $('#dogSectionTitle').show();
                    $('#dogCardsRow').show();
                    $('#catSectionTitle').hide();
                    $('#catCardsRow').hide();
                }
            });
        } else if (species === 'Cat') {
            $.ajax({
                url: '../../../controllers/AnimalController/loadCards.php',
                type: 'GET',
                data: { species: 'Cat', status: status },
                success: function (response) {
                    $('#catCardsRow').html(response);
                    $('#catSectionTitle').show();
                    $('#catCardsRow').show();
                    $('#dogSectionTitle').hide();
                    $('#dogCardsRow').hide();
                }
            });
        } else {
            $.ajax({
                url: '../../../controllers/AnimalController/loadCards.php',
                type: 'GET',
                data: { species: 'Dog', status: status },
                success: function (response) {
                    $('#dogCardsRow').html(response);
                    $('#dogSectionTitle').show();
                    $('#dogCardsRow').show();
                }
            });
            $.ajax({
                url: '../../../controllers/AnimalController/loadCards.php',
                type: 'GET',
                data: { species: 'Cat', status: status },
                success: function (response) {
                    $('#catCardsRow').html(response);
                    $('#catSectionTitle').show();
                    $('#catCardsRow').show();
                }
            });
        }
    }

    // Initial load
    const defaultSpecies = $('#speciesFilter').val();
    const defaultStatus = $('#statusFilter').val();
    loadAnimalCards(defaultSpecies, defaultStatus);

    // Filters
    $('#speciesFilter, #statusFilter').on('change', function () {
        const species = $('#speciesFilter').val();
        const status = $('#statusFilter').val();
        loadAnimalCards(species, status);
    });
});

function showAnimalDetails(animalId) {
    $.ajax({
        url: '../../../models/getAnimalDetails.php', 
        type: 'GET',
        data: { animalId: animalId },
        dataType: 'json',
        success: function(response) {
            if (response.error) {
                console.error("Server Error:", response.error);
                alert(response.error);
                return;
            }

            $('#animalImage').attr('src', '/' + response.image);
            $('#animalName').text(response.animalName);
            $('#animalSpecies').text(response.species);
            $('#animalGender').text(response.gender);
            $('#animalStatus').text(response.status);
            $('#animalAge').text(response.age);
            $('#animalBirthday').text(response.birthday);
            $('#animalIntakeType').text(response.intakeType);
            $('#animalIntakeDate').text(response.intakeDate);
            $('#animalDescription').text(response.description);

            $('#animalCondition').text(response.condition); 
            $('#animalAntiRabies').text(response.antiRabies);
            $('#animalVaccine').text(response.vaccine);
            $('#animalNeutered').text(response.neutered);
            $('#animalDeticked').text(response.deticked);
            $('#animalDewormed').text(response.dewormed);

            $('#adoptButton').attr('href', '../Adoption/adopt.php?animalId=' + animalId);

            $('#animalModal').modal('show');
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            console.log('Response:', xhr.responseText);
            alert('Error fetching animal details. Check console log.');
        }
    });
}



$(document).on('click', '.viewDetailsBtn', function() {
    var animalId = $(this).data('id');
    showAnimalDetails(animalId);
});

$(document).ready(function () {
    function loadAnimalCards(species, status) {
        $.ajax({
            url: '../../../controllers/AnimalController/loadCards.php',
            type: 'GET',
            data: { species: species, status: status },
            success: function (response) {
                $('#animalCardsContainer').html(response);
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", error);
                $('#animalCardsContainer').html('<p class="text-danger">Failed to load animals.</p>');
            }
        });
    }

    loadAnimalCards('Dog', '');

    $('#showDogs').on('click', function () {
        $(this).addClass('active');
        $('#showCats').removeClass('active');
        loadAnimalCards('Dog', '');
    });

    $('#showCats').on('click', function () {
        $(this).addClass('active');
        $('#showDogs').removeClass('active');
        loadAnimalCards('Cat', '');
    });

    $('#statusFilter').on('change', function () {
        const status = $(this).val();
        const species = $('#showDogs').hasClass('active') ? 'Dog' : 'Cat';
        loadAnimalCards(species, status);
    });

    $(document).on('click', '.viewDetailsBtn', function() {
        var animalId = $(this).data('id');
        showAnimalDetails(animalId);
    });
});
</script>
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).on('click', '#adoptButton', function(event) {
    event.preventDefault();
    var href = $(this).attr('href');

    Swal.fire({
        title: 'Are you sure you want to adopt?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'No',
        customClass: {
            confirmButton: 'btn btn-confirm',
            cancelButton: 'btn btn-cancel'
        },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = href;
        }
    });
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const sidebar = document.querySelector(".sidebar");
  const toggleBtn = document.querySelector("#sidebarToggleTop");
  const contentWrapper = document.querySelector("#content-wrapper");

  if (sidebar && toggleBtn && contentWrapper) {
    toggleBtn.addEventListener("click", function () {
      if (window.innerWidth > 768) {
        sidebar.classList.toggle("collapsed");
        // adjust margin manually
        if (sidebar.classList.contains("collapsed")) {
          contentWrapper.style.marginLeft = "80px";
        } else {
          contentWrapper.style.marginLeft = "225px";
        }
      } else {
        sidebar.classList.toggle("active");
        contentWrapper.style.marginLeft = "0";
      }
    });
  }
});
</script>

<!--</body>-->
<!--</html>-->
