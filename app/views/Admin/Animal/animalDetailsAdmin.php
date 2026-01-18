<?php
require_once __DIR__ . '/../../../../config/connection.php';
include __DIR__ . '/../Dashboard/dashboardAdmin.php';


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

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animal Details</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        .dataTables_length {
            display: none;
        }

        th {
            text-align: center;
        }

        #tbody {
            align-items: center;
            text-align: center;
        }

        .image-container {
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .modal-header {
            background-color: #CC7B60;
            color: white;
        }

        @media (max-width: 768px) {

            .table_header {
                display: none;
            }

            #animalTableAdmin,
            #animalTableAdmin tbody,
            #animalTableAdmin tr {
                display: block;
                width: 100%;
            }

            #animalTableAdmin tr {
                background: #fff;
                border: 1px solid #e0e0e0;
                border-radius: 14px;
                padding: 14px;
                margin-bottom: 18px;
            }

            #animalTableAdmin td {
                display: grid;
                grid-template-columns: 120px 1fr;
                gap: 10px;
                padding: 8px 0;
                border: none;
                align-items: center;
                text-align: left !important;
                font-size: 0.95rem;
            }

            #animalTableAdmin td::before {
                content: attr(data-th);
                font-weight: 600;
                color: #d07a5a;
                white-space: nowrap;
            }

            #animalTableAdmin td img {
                max-width: 100%;
                height: auto;
                border-radius: 8px;
            }

            #animalTableAdmin td img[alt="QR Code"] {
                max-width: 120px;
            }


            #adoptionTableAdmin td .btn-group-cell {
                display: flex;
                flex-wrap: wrap;
                gap: 0.25rem;
                justify-content: flex-start;
            }

            /* Individual buttons */
            #adoptionTableAdmin td .btn-group-cell button {
                flex: 0 0 auto;
                white-space: nowrap;
            }

            #animalTableAdmin td a.btn {
                width: fit-content;
            }
        }
    </style>
</head>

<body>


    <div class="container mt-3">

        <div class="d-flex justify-content-start mb-3">
            <button class="btn" style="background-color: #37482bff; color: white;" onclick="openAddModal()">
                Add Animal
            </button>
        </div>

        <div class="animalTable">
            <table id="animalTableAdmin" class="table table-hover table-bordered">
                <thead class="table-light table_header">
                    <tr>
                        <th>Animal Image</th>
                        <th>Animal Name</th>
                        <th>Gender</th>
                        <th>Status</th>
                        <th>QR Code</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="tbody">
                    <!-- Data will be populated by DataTables via AJAX -->
                </tbody>
            </table>
        </div>

        <!-- Update Modal-->
        <div class="modal fade" id="animalModal" tabindex="-1" aria-labelledby="animalModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="animalModalLabel">Update Animal Details</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" style="color: white;">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="animalForm" enctype="multipart/form-data">
                            <input type="hidden" id="animalId" name="animalId">
                            <div class="form-group text-center">
                                <label>Animal Image</label>
                                <div class="image-container mb-2">
                                    <img id="currentImage" src="../../../../assets/img/img/default.jpg"
                                        alt="Animal Image"
                                        style="width: 180px; height: 180px; object-fit: cover; border-radius: 10px; border: 2px solid #ddd;">
                                </div>

                                <input type="file" class="form-control-file" id="image" name="image" accept="image/*" onchange="previewImage(event)">
                                <small class="text-muted">Select new image to replace current photo</small>
                            </div>

                            <div class="form-group">
                                <label for="animalName">Animal Name</label>
                                <input type="text" class="form-control" id="animalName" name="animalName">
                            </div>
                            <div class="form-group">
                                <label for="species">Species</label>
                                <select class="form-control" id="species" name="species">
                                    <option value="Dog">Dog</option>
                                    <option value="Cat">Cat</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="gender">Gender</label>
                                <select class="form-control" id="gender" name="gender">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="status">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="Adoptable">Adoptable</option>
                                    <option value="In Foster">In Foster</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Adopted">Adopted</option>
                                    <option value="Medical Hold">Medical Hold</option>
                                    <option value="Escaped/Lost">Escaped/Lost</option>
                                    <option value="Pending Adoption">Pending Adoption</option>
                                    <option value="Pending Transfer">Pending Transfer</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="age">Age</label>
                                <input type="text" class="form-control" id="age" name="age">
                            </div>

                            <div class="form-group">
                                <label for="birthday">Birthday</label>
                                <input type="date" class="form-control" id="birthday" name="birthday">
                            </div>

                            <div class="form-group">
                                <label for="intakeType">Intake Type</label>
                                <select class="form-control" id="intakeType" name="intakeType">
                                    <option value="Stray">Stray</option>
                                    <option value="External Transfer">External Transfer</option>
                                    <option value="Owner Surrender">Owner Surrender</option>
                                    <option value="Born in Care">Born in Care</option>
                                    <option value="Return to Rescue">Return to Rescue</option>
                                    <option value="Abandoned">Abandoned</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="intakeDate">Intake Date</label>
                                <input type="date" class="form-control" id="intakeDate" name="intakeDate">
                            </div>

                            <div class="form-group">
                                <label for="conditions">Condition</label>
                                <select class="form-control" id="conditions" name="conditions">
                                    <option value="Healthy">Healthy</option>
                                    <option value="Pregnant">Pregnant</option>
                                    <option value="Injured">Injured</option>
                                    <option value="Sick">Sick</option>
                                    <option value="Feral">Feral</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea name="description" id="description" rows="6" class="form-control"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="antiRabies">w/ Anti Rabies</label>
                                <select name="antiRabies" id="antiRabies" class="form-control">
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="vaccine">w/ 5-in-1 Vaccine</label>
                                <select name="vaccine" id="vaccine" class="form-control">
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="neutered">Neutered</label>
                                <select name="neutered" id="neutered" class="form-control">
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="deticked">Deticked</label>
                                <select name="deticked" id="deticked" class="form-control">
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="dewormed">Dewormed</label>
                                <select name="dewormed" id="dewormed" class="form-control">
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="saveAnimalBtn" class="btn btn-primary" onclick="updateAnimal()">
                            <i class="fa fa-save"></i> Save changes
                        </button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ADD ANIMAL MODAL -->
        <div class="modal fade" id="addAnimalModal" tabindex="-1" aria-labelledby="addAnimalModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addAnimalModalLabel">Add New Animal</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" style="color: white;">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="addAnimalForm" enctype="multipart/form-data">

                            <div class="form-group text-center">
                                <label>Animal Image</label>
                                <div class="image-container mb-2">
                                    <img id="addAnimalImagePreview" src="../../../../assets/img/img/default.jpg"
                                        alt="Animal Image"
                                        style="width: 180px; height: 180px; object-fit: cover; border-radius: 10px; border: 2px solid #ddd;">
                                </div>

                                <input type="file" class="form-control-file" id="addImage" name="image" accept="image/*"
                                    onchange="previewAddImage(event)">
                            </div>

                            <div class="form-group">
                                <label for="addAnimalName">Animal Name</label>
                                <input type="text" class="form-control" id="addAnimalName" name="animalName" required>
                            </div>

                            <div class="form-group">
                                <label for="addSpecies">Species</label>
                                <select class="form-control" id="addSpecies" name="species">
                                    <option value="Dog">Dog</option>
                                    <option value="Cat">Cat</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="addGender">Gender</label>
                                <select class="form-control" id="addGender" name="gender">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="addStatus">Status</label>
                                <select class="form-control" id="addStatus" name="status">
                                    <option value="Adoptable">Adoptable</option>
                                    <option value="In Foster">In Foster</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Adopted">Adopted</option>
                                    <option value="Medical Hold">Medical Hold</option>
                                    <option value="Escaped/Lost">Escaped/Lost</option>
                                    <option value="Pending Adoption">Pending Adoption</option>
                                    <option value="Pending Transfer">Pending Transfer</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="addAge">Age</label>
                                <input type="text" class="form-control" id="addAge" name="age">
                            </div>

                            <div class="form-group">
                                <label for="addBirthday">Birthday</label>
                                <input type="date" class="form-control" id="addBirthday" name="birthday">
                            </div>

                            <div class="form-group">
                                <label for="addIntakeType">Intake Type</label>
                                <select class="form-control" id="addIntakeType" name="intakeType">
                                    <option value="Stray">Stray</option>
                                    <option value="External Transfer">External Transfer</option>
                                    <option value="Owner Surrender">Owner Surrender</option>
                                    <option value="Born in Care">Born in Care</option>
                                    <option value="Return to Rescue">Return to Rescue</option>
                                    <option value="Abandoned">Abandoned</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="addIntakeDate">Intake Date</label>
                                <input type="date" class="form-control" id="addIntakeDate" name="intakeDate">
                            </div>

                            <div class="form-group">
                                <label for="addConditions">Condition</label>
                                <select class="form-control" id="addConditions" name="conditions">
                                    <option value="Healthy">Healthy</option>
                                    <option value="Pregnant">Pregnant</option>
                                    <option value="Injured">Injured</option>
                                    <option value="Sick">Sick</option>
                                    <option value="Feral">Feral</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="addDescription">Description</label>
                                <textarea name="description" id="addDescription" rows="6" class="form-control"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="addAntiRabies">w/ Anti Rabies</label>
                                <select name="antiRabies" id="addAntiRabies" class="form-control">
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="addVaccine">w/ 5-in-1 Vaccine</label>
                                <select name="vaccine" id="addVaccine" class="form-control">
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="addNeutered">Neutered</label>
                                <select name="neutered" id="addNeutered" class="form-control">
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="addDeticked">Deticked</label>
                                <select name="deticked" id="addDeticked" class="form-control">
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="addDewormed">Dewormed</label>
                                <select name="dewormed" id="addDewormed" class="form-control">
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>

                        </form>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" form="addAnimalForm">
                            <i class="fa fa-save"></i> Save Animal
                        </button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>


    <script>
        function applyAnimalMobileLabels() {
            const headers = [];

            $('#animalTableAdmin thead th').each(function() {
                headers.push($(this).text().trim());
            });

            $('#animalTableAdmin tbody tr').each(function() {
                $(this).find('td').each(function(index) {
                    $(this).attr('data-label', headers[index] || '');
                });
            });
        }

        $(document).ready(function() {
            // Initialize DataTable
            var table = $('#animalTableAdmin').DataTable({
                processing: true,
                serverSide: true,
                responsive: false, // ❗ REQUIRED

                ajax: {
                    url: '../../../models/animal_dataTable.php',
                    type: 'POST'
                },

                columns: [{
                        data: 'image',
                        render: function(data) {
                            return '<img src="' + data + '" style="width:140px;height:auto;" alt="Animal Image">';
                        }
                    },
                    {
                        data: 'animalName'
                    },
                    {
                        data: 'gender'
                    },
                    {
                        data: 'status'
                    },
                    {
                        data: 'animalId',
                        render: function(data, type, row) {
                            return `
                    <img src="../../../../assets/img/uploads/qr/${data}_QR.png"
                         style="width:90px;height:90px;"><br>
                    <a href="../../../../assets/img/uploads/qr/${data}_QR.png"
                       download="${row.animalName}_QR.png"
                       class="btn btn-sm btn-success mt-1">
                       <i class="fa fa-download"></i> Download
                    </a>
                `;
                        }
                    },
                    {
                        data: 'animalId',
                        render: function(data) {
                            return `
    <div class="btn-group-cell">
        <button class="btn btn-warning btn-sm" onclick="openUpdateModal(${data})">
            <i class="fa fa-pen"></i>
        </button>
        <button class="btn btn-danger btn-sm" onclick="deleteAnimal(${data})">
            <i class="fa fa-trash"></i>
        </button>
    </div>

                `;
                        }
                    }
                ],

                scrollY: 500,
                scrollCollapse: true,
                scroller: true,

                drawCallback: function() {
                    mapTHToTD('animalTableAdmin');
                }

            });


            // ADD ANIMAL 
            window.openAddModal = function() {
                $('#addAnimalForm')[0].reset();
                $('#addAnimalImagePreview').attr('src', '../../../../assets/img/img/default.jpg');
                $('#addAnimalModal').modal('show');
            };

            // FUNCTION TO ADD ANIMAL (for addAnimalForm)
            $('#addAnimalForm').submit(function(event) {
                event.preventDefault();
                var formData = new FormData(this);

                $.ajax({
                    url: '../../../controllers/AnimalController/addAnimals.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#addAnimalModal').modal('hide');
                        $('#animalTableAdmin').DataTable().ajax.reload();

                        swal({
                            title: "Success",
                            text: "Animal added successfully!",
                            icon: "success",
                            timer: 2000,
                            buttons: false
                        });
                    },
                    error: function() {
                        swal({
                            title: "Error",
                            text: "Something went wrong while adding animal.",
                            icon: "error",
                            timer: 2000,
                            buttons: false
                        });
                    }
                });
            });

            function mapTHToTD(tableId) {
                const headers = [];

                $(`#${tableId} thead th`).each(function() {
                    headers.push($(this).text().trim());
                });

                $(`#${tableId} tbody tr`).each(function() {
                    $(this).find('td').each(function(i) {
                        $(this).attr('data-th', headers[i] || '');
                    });
                });
            }
            $('#animalForm').submit(function(e) {
                e.preventDefault();
                updateAnimal();
            });

            // UPDATE ANIMAL
            window.openUpdateModal = function(animalId) {
                $.ajax({
                    url: '../../../models/getAnimalProfile.php',
                    type: 'GET',
                    data: {
                        animalId: animalId
                    },
                    success: function(data) {
                        var animal = JSON.parse(data);
                        $('#animalId').val(animal.animalId);
                        $('#animalName').val(animal.animalName);
                        $('#species').val(animal.species);
                        $('#gender').val(animal.gender);
                        $('#status').val(animal.status);
                        $('#age').val(animal.age);
                        $('#birthday').val(animal.birthday);
                        $('#intakeType').val(animal.intakeType);
                        $('#intakeDate').val(animal.intakeDate);
                        $('#conditions').val(animal.conditions);
                        $('#description').val(animal.description);
                        $('#antiRabies').val(animal.antiRabies);
                        $('#vaccine').val(animal.vaccine);
                        $('#neutered').val(animal.neutered);
                        $('#deticked').val(animal.deticked);
                        $('#dewormed').val(animal.dewormed);
                        $('#currentImage').attr('src', animal.image && animal.image !== '' ?
                            '../../../../' + animal.image :
                            '../../../../assets/img/img/default.jpg');
                        $('#animalModalLabel').text('Update Animal Details');
                        $('#saveAnimalBtn').attr('onclick', 'updateAnimal()');
                        $('#animalModal').modal('show');
                    },
                    error: function() {
                        swal('Error', 'Unable to fetch animal details.', 'error');
                    }
                });
            };

            // FUNCTION TO ADD ANIMAL
            window.saveAnimal = function() {
                var form = $('#animalForm')[0];
                var formData = new FormData(form);

                $.ajax({
                    url: '../../../controllers/AnimalController/addAnimals.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#animalModal').modal('hide');
                        $('#animalTableAdmin').DataTable().ajax.reload();

                        swal({
                            title: "Success",
                            text: "Animal added successfully",
                            icon: "success",
                            timer: 2000,
                            buttons: false
                        });
                    },
                    error: function() {
                        swal({
                            title: "Error",
                            text: "Something went wrong while adding.",
                            icon: "error",
                            timer: 2000,
                            buttons: false
                        });
                    }
                });
            };

            //FUNCTION TO UPDATE ANIMAL
            window.updateAnimal = function() {
                var form = $('#animalForm')[0];
                var formData = new FormData(form);

                $.ajax({
                    url: '../../../controllers/AnimalController/updateAnimal.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#animalModal').modal('hide');
                        $('#animalTableAdmin').DataTable().ajax.reload();

                        swal({
                            title: "Success",
                            text: "Animal updated successfully",
                            icon: "success",
                            timer: 2000,
                            buttons: false
                        });
                    },
                    error: function() {
                        swal({
                            title: "Error",
                            text: "Something went wrong while updating.",
                            icon: "error",
                            timer: 2000,
                            buttons: false
                        });
                    }
                });
            };

            //DELETE ANIMAL
            window.deleteAnimal = function(animalId) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to retrieve this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '../../../controllers/AnimalController/deleteAnimal.php',
                            type: 'POST',
                            data: {
                                animalId: animalId
                            },
                            success: function(response) {
                                Swal.fire('Deleted!', 'Animal has been deleted.', 'success');
                                $('#animalTableAdmin').DataTable().ajax.reload();
                            },
                            error: function() {
                                Swal.fire('Failed!', 'Error deleting animal.', 'error');
                            }
                        });
                    }
                });
            }
        });

        // PREVIEW ADD IMAGE INSTANTLY
        function previewAddImage(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                $('#addAnimalImagePreview').attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
        }

        //PREVIEW UPDATE IMAGE INSTANTLY
        function previewImage(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                $('#currentImage').attr('src', e.target.result);
            };
            reader.readAsDataURL(file);
        }
    </script>
</body>