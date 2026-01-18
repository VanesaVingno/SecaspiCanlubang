<?php
include '../../../../config/connection.php';
include '../Homepage/dashboardV1.php';


$userId = $_SESSION['userId'];
$query = "SELECT firstName, lastName FROM users WHERE userId = ?";
$stmt = mysqli_prepare($conn, $query);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $userId);
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_bind_result($stmt, $firstName, $lastName);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
    } else {
        echo "Error executing SQL statement: " . mysqli_stmt_error($stmt);
    }
} else {
    echo "Error preparing SQL statement: " . mysqli_error($conn);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adoption History</title>
    <link href="../../../../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="../../../../assets/css/sb-admin-2.css" rel="stylesheet">
    <link href="../../../../assets/css/style.css" rel="stylesheet">
    <style>
        .adoptionTable {
            height: 80vh;
        }

        #content-wrapper {
            margin-left: 225px;
            height: 100vh;
            overflow-y: auto;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            #content-wrapper {
                margin-left: 0 !important;
                height: auto;
                overflow-y: visible;
            }
        }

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

        /* CONTENT WRAPPER */
        #content-wrapper {
            margin-left: 225px;
            padding: 90px 30px 30px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        /* When sidebar collapses */
        .sidebar.collapsed~#content-wrapper {
            margin-left: 80px;
            transition: all 0.3s ease;
        }

        #content-wrapper {
            margin-left: 225px;
            height: 100vh;
            overflow-y: auto;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            #content-wrapper {
                margin-left: 0;
                height: auto;
                overflow-y: visible;
            }
        }

        .topbar {
            position: fixed;
            top: 0;
            margin-bottom: 0 !important;
            right: 0;
            height: 70px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            z-index: 1000;

        }

        .table-responsive {
            margin-top: 20px;
        }

        .table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background-color: #CC7B60 !important;
            color: white !important;
            text-align: center;
        }

        .table td.status {
            font-weight: 600;
            text-align: center;
            color: #fff;
            border-radius: 6px;
            padding: 5px 10px;
        }

        #statusDropdown {
            background-color:#E07A5F !important;
            border-color: #E07A5F!important;
            color: #fff !important;
            font-weight: 600;
        }

        .dropdown-menu {
            z-index: 3000 !important;
            position: absolute !important;
        }

        #statusDropdown:hover,
        #statusDropdown:focus,
        #statusDropdown:active {
            background-color: #F5C9B0 !important;
            border-color: #F5C9B0!important;
            color: #fff !important;
        }

        .modal-header {
            background-color: #E07A5F !important;
            color: white !important;
            border-top-left-radius: 0.3rem;
            border-top-right-radius: 0.3rem;
        }

        .modal-header .modal-title {
            color: white !important;
        }

        .modal-header .close {
            color: white !important;
            opacity: 1;
        }
    </style>
</head>

<?php
$userName = $firstName . ' ' . $lastName;

$query = "SELECT * FROM adoption WHERE name = ? ORDER BY adoptionId DESC";
$stmt = mysqli_prepare($conn, $query);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $userName);
    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);

        // Table styles
        echo '<style>
    .view-application-link {
        text-decoration: none;
        background-color: #F5C9B0;
        border-radius: 5px;
        padding: 8px 12px;
        margin-top: 10px;
        color: white;
        display: inline-block;
        font-size: 0.9rem;
    }
    .view-application-link i {
        margin-left: 5px;
    }
    thead th {
        position: sticky;
        top: 0;
        z-index: 2; /* taasan para di matabunan */
        background: #7A8F6A;  /* ✅ dito final color */
        color: white;
        text-align: center;
    }
    tbody td {
        text-align: center;
        vertical-align: middle;
    }
    .table-responsive {
        max-height: 550px;
        overflow-y: auto;
    }
    .badge-success { background-color: #28a745; color: white; }
    .badge-warning { background-color: #ffc107; color: black; }
    .badge-danger { background-color: #dc3545; color: white; }
    .badge-secondary { background-color: #6c757d; color: white; }
</style>';

        echo '<div class="container mt-4">';

        echo '<div class="dropdown">';
        echo '<button class="btn dropdown-toggle" type="button" id="statusDropdown" data-bs-toggle="dropdown" aria-expanded="false">Status</button>';
        echo '<ul class="dropdown-menu" aria-labelledby="statusDropdown">';
        echo '<li><a class="dropdown-item" href="#" onclick="filterTable(\'\')">All</a></li>';
        echo '<li><a class="dropdown-item" href="#" onclick="filterTable(\'Approved\')">Approved</a></li>';
        echo '<li><a class="dropdown-item" href="#" onclick="filterTable(\'Pending\')">Pending</a></li>';
        echo '<li><a class="dropdown-item" href="#" onclick="filterTable(\'Rejected\')">Rejected</a></li>';
        echo '</ul>';
        echo '</div>';


        echo '<div class="table-responsive">';
        echo '<table class="table table-bordered">';
        echo '<thead><tr>
                <th>Status</th>
                <th>Animal Name</th>
                <th>Application Date</th>
                <th>Name</th>
                <th>View Your Application</th>
              </tr></thead>';
        echo '<tbody id="adoptionTableBody">';

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $status = $row["status"] ?? 'Pending';
                $badgeClass = 'badge-warning';

                if ($status === 'Approved') $badgeClass = 'badge-success';
                elseif ($status === 'Rejected') $badgeClass = 'badge-danger';
                elseif ($status === 'Pending' || empty($status)) {
                    $status = 'Pending';
                    $badgeClass = 'badge-warning';
                } else $badgeClass = 'badge-secondary';

                $badgeHtml = '<span class="badge ' . $badgeClass . '">' . htmlspecialchars($status) . '</span>';

                echo '<tr>';
                echo '<td data-label="Status">' . $badgeHtml . '</td>';
                echo '<td data-label="Animal Name">' . htmlspecialchars($row["animalName"]) . '</td>';
                echo '<td data-label="Application Date">' . htmlspecialchars($row["applicationDate"]) . '</td>';
                echo '<td data-label="Name">' . htmlspecialchars($row["name"]) . '</td>';
                echo '<td data-label="View"><a href="#" data-toggle="modal" data-target="#applicationModal" onclick="showAdoptionDetails(' . $row["adoptionId"] . ')" class="view-application-link">View <i class="fas fa-eye"></i></a></td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="5" style="text-align:center;">No Records Found</td></tr>';
        }

        echo '</tbody></table></div></div>';
    } else {
        echo '<div class="container mt-5"><div class="alert alert-danger">Error executing SQL: ' . mysqli_stmt_error($stmt) . '</div></div>';
    }
    mysqli_stmt_close($stmt);
} else {
    echo '<div class="container mt-5"><div class="alert alert-danger">Error preparing SQL: ' . mysqli_error($conn) . '</div></div>';
}

mysqli_close($conn);
?>
<!-- Adoption Table End  -->
</div>
</div>
</div>


<!-- Modal for displaying adoption details -->
<div class="modal fade" id="applicationModal" tabindex="-1" role="dialog" aria-labelledby="applicationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">

                <h5 class="modal-title" id="applicationModalLabel"><strong>Adoption Details</strong></h5><br>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body text-dark">
                <div class="container-fluid">
                    <div class="row">
                        <!-- Animal Card -->
                        <div class="col-md-4">
                            <img src="" id="animalImage" class="card-img-top img-fluid rounded" alt="Animal Image">
                            <h4 class="fw-bold text-dark mb-2" id="animalName">Animal Name</h4><br>
                            <div class="card mb-3 text-dark">
                                <div class="card-body text-start">
                                    <p class="card-text"><strong>Application Date:</strong> <span id="applicationDate" class="fw-bold text-dark"></span></p>
                                    <p class="card-text"><strong>Name:</strong> <span id="userName" class="fw-bold text-dark"></span></p>
                                    <p class="card-text"><strong>Age:</strong> <span id="age" class="fw-bold text-dark"></span></p>
                                    <p class="card-text"><strong>Email:</strong> <span id="emailAddress" class="fw-bold text-dark"></span></p>
                                    <p class="card-text"><strong>Location:</strong> <span id="location" class="fw-bold text-dark"></span></p>
                                    <p class="card-text"><strong>Contact No:</strong> <span id="contactNo" class="fw-bold text-dark"></span></p>
                                    <p class="card-text"><strong>Facebook Link:</strong> <span id="fbLink" class="fw-bold text-dark"></span></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="row">
                                <!-- Left column -->
                                <div class="col-md-6">

                                    <p style="text-align: ;"><strong>1. Why did you decide to adopt an animal?</strong><br> <span id="data1" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>2. Have you adopted from us before?</strong><br> <span id="data2" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>3. If YES, when?</strong><br> <span id="data3" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>4. What type of residence do you live in?</strong><br> <span id="data4" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>5. Is the residence for RENT? If YES, please secure a written letter from your landlord that pets are allowed.</strong><br> <span id="data5" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>6. Who do you live with? Please be specific.</strong><br> <span id="data6" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>7. How long have you lived in the address registered here?</strong><br> <span id="data7" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>8. Are you planning to move in the next six (6) months?</strong><br> <span id="data8" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>9. If YES, where? Please leave a specific address.</strong><br> <span id="data9" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>10. Will the whole family be involved in the care of the animal?</strong><br> <span id="data10" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>11. If NO, please explain.</strong><br> <span id="data11" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>12. Is there anyone in your household who has objection(s) to the arrangement?</strong><br> <span id="data12" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>13. If YES, please explain.</strong><br> <span id="data13" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>14. Are there any children who visit your home frequently?</strong><br> <span id="data14" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>15. Are there any other regular visitors on your home which your new companion (dog) must get along?</strong><br> <span id="data15" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p class="card-text"><strong>Profession:</strong> <span id="profession" class="fw-bold text-dark"></span></p>
                                    <p class="card-text"><strong>Facebook Name:</strong> <span id="fbName" class="fw-bold text-dark"></span></p>
                                </div>

                                <div class="col-md-6">
                                    <p style="text-align: ;"><strong>16. Are there any member of your household who has an allergy to cats and dogs?</strong><br> <span id="data16" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>17. If YES, who?</strong><br> <span id="data17" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>18. What will happen to this animal if you have to move unexpectedly?</strong><br> <span id="data18" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>19. What kind of behavior(s) of the dog do you feel you will be unable to accept?</strong><br> <span id="data19" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>20. How many hours in an average work day will your companion animal spend without a human? </strong><br> <span id="data20" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>21. What will happen to your companion animal when you go on vacation or in case of emergency?</strong><br> <span id="data21" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>22. Do you have a regular veterinarian?</strong><br> <span id="data22" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>23. If YES, please provide these information: Name, Address and Contact Number</strong><br> <span id="data23" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>24. Do you have other companion animals?</strong><br> <span id="data24" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>25. If YES, please specify what type and the total number.</strong><br> <span id="data25" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>26. In which part of the house will the animal stay?</strong><br> <span id="data26" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>27. Where will this animal be kept during the day and during night? Please specify.</strong><br> <span id="data27" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>28. Do you have a fenced yard? If YES, please specify the height and type.</strong><br> <span id="data28" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>29. If NO fence, how will you handle the dog's exercise and toilet duties?</strong><br> <span id="data29" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>30. If adopting a cat, where will be the litter box be kept?</strong><br> <span id="data30" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                    <p style="text-align: ;"><strong>31. Upload a Valid ID</strong><br> <span id="data31" style="display: inline-block; padding: 5px; border: 2px solid #ccc; border-radius: 5px; width: 100%;"></span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- jQuery (dapat mauna) -->
        <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

        <!-- Bootstrap Bundle (kasama na Popper.js) -->
        <script src="../../../../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

        <!-- SB Admin at iba pang scripts (dapat laging after bootstrap) -->
        <script src="../../../../assets/vendor/jquery-easing/jquery.easing.min.js"></script>
        <script src="../../../../assets/js/sb-admin-2.min.js"></script>
        <script src="../../../../assets/vendor/chart.js/Chart.min.js"></script>
        <script src="../../../../assets/js/demo/chart-area-demo.js"></script>
        <script src="../../../../assets/js/demo/chart-pie-demo.js"></script>

        <script>
            function filterTable(status) {
                const rows = document.querySelectorAll('#adoptionTableBody tr');
                rows.forEach(row => {
                    const statusBadge = row.querySelector('td .badge').textContent.trim();
                    if (status === '' || statusBadge === status) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }

            function showAdoptionDetails(adoptionId) {
                $.ajax({
                    url: '../../../models/getAdoptionDetails.php',
                    type: 'GET',
                    data: {
                        adoptionId: adoptionId
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#animalImage').attr('src', response.image);
                        $('#animalName').text(response.animalName);
                        $('#applicationDate').text(response.applicationDate);
                        $('#userName').text(response.name);
                        $('#age').text(response.age);
                        $('#emailAddress').text(response.emailAddress);
                        $('#location').text(response.location);
                        $('#contactNo').text(response.contactNo);
                        $('#profession').text(response.profession);
                        $('#fbName').text(response.fbName);
                        $('#fbLink').text(response.fbLink);
                        $('#data1').text(response.data1);
                        $('#data2').text(response.data2);
                        $('#data3').text(response.data3);
                        $('#data4').text(response.data4);
                        $('#data5').text(response.data5);
                        $('#data6').text(response.data6);
                        $('#data7').text(response.data7);
                        $('#data8').text(response.data8);
                        $('#data9').text(response.data9);
                        $('#data10').text(response.data10);
                        $('#data11').text(response.data11);
                        $('#data12').text(response.data12);
                        $('#data13').text(response.data13);
                        $('#data14').text(response.data14);
                        $('#data15').text(response.data15);
                        $('#data16').text(response.data16);
                        $('#data17').text(response.data17);
                        $('#data18').text(response.data18);
                        $('#data19').text(response.data19);
                        $('#data20').text(response.data20);
                        $('#data21').text(response.data21);
                        $('#data22').text(response.data22);
                        $('#data23').text(response.data23);
                        $('#data24').text(response.data24);
                        $('#data25').text(response.data25);
                        $('#data26').text(response.data26);
                        $('#data27').text(response.data27);
                        $('#data28').text(response.data28);
                        $('#data29').text(response.data29);
                        $('#data30').text(response.data30);
                        $('#data31').text(response.data31);

                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching adoption details:', error);
                        alert('Error fetching adoption details.');
                    }
                });
            }

            $(document).ready(function() {
                loadNotifications();
                setInterval(loadNotifications, 30000);
            });
        </script>
        <script>
            $(document).ready(function() {
                // Sidebar toggle handler
                $('#sidebarToggle, #sidebarToggleTop').on('click', function(e) {
                    e.preventDefault();
                    $('body').toggleClass('sidebar-toggled');
                    $('.sidebar').toggleClass('toggled');

                    // Adjust content wrapper when sidebar is closed
                    if ($('.sidebar').hasClass('toggled')) {
                        $('#content-wrapper').css('margin-left', '80px'); // collapsed width
                    } else {
                        $('#content-wrapper').css('margin-left', '225px'); // expanded width
                    }
                });
            });
        </script>
        </body>

</html>