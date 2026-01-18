<?php
session_start(); // 

require_once __DIR__ . '/../../../../config/connection.php';

$userType = $_SESSION['type'];
if ($userType != 'admin') {
    header('location: ../../../controllers/AuthController/login.php');

    exit();
}


$AdminId = $_SESSION['userId'];
$firstName = '';
$lastName  = '';
$profileImage = 'user.png';

$query = "SELECT firstName, lastName, profileImage FROM users WHERE userId = ?";
$stmt = mysqli_prepare($conn, $query);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $AdminId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && $row = mysqli_fetch_assoc($result)) {
        $firstName    = $row['firstName'];
        $lastName     = $row['lastName'];
        $profileImage = !empty($row['profileImage']) ? $row['profileImage'] : 'user.png';
    }

    mysqli_stmt_close($stmt);
}
$stmt = $conn->prepare("
    SELECT n.id, n.title, n.message, n.created_at, n.is_read
    FROM notifications n
    WHERE n.userId = ? AND n.target = 'admin'
    ORDER BY n.created_at DESC
");
$stmt->bind_param("i", $adminId);
$stmt->execute();
$result = $stmt->get_result();
$notifications = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$conn->query("UPDATE notifications SET is_read = 1 WHERE target = 'admin'");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <link href="../../../../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="../../../../assets/css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        #accordionSidebar {
            background-color: #CC7B60 !important;
            background-image: none !important;
        }

        .dropdown-header {
            background-color: #e3896b !important;
            border: #CC7B60 !important;
        }

        #notifList {
            width: 350px;
            max-height: 400px;
            overflow-y: auto;
            white-space: normal;
            word-wrap: break-word;
            border-radius: 12px;
        }

        #notifList .dropdown-header {
            background-color: #e3896b !important;
            color: white;
            border-radius: 12px 12px 0 0;
        }

        #notifList .notif-item {
            display: block;
            padding: 12px;
            border-bottom: 1px solid #f0f0f0;
            transition: background 0.2s;
            text-decoration: none;
        }

        #notifList .notif-item:hover {
            background: #f9f9f9;
        }

        #notifList .notif-message {
            font-size: 14px;
            color: #333;
        }

        #notifList .notif-time {
            font-size: 12px;
            color: gray;
        }

        #notifList .empty {
            text-align: center;
            padding: 15px;
            color: gray;
        }

        /* Bell notification badge */
        .badge-counter {
            position: absolute;
            top: 0px;
            right: 0px;
            transform: translate(50%, -50%);
            font-size: 11px;
            padding: 4px 6px;
            border-radius: 50%;
            min-width: 18px;
            text-align: center;
            z-index: 1000;
        }

        .notif-items {
            max-width: 100%;
            word-wrap: break-word;
            word-break: break-word;
            white-space: normal;
        }

        .notif-items .fw-bold {
            font-size: 16px;
            line-height: 1.5;
        }

        .notif-items small {
            display: block;
            margin-top: 6px;
            font-size: 13px;
        }

        .notif-item {
            position: relative;
        }

        .notif-item.unread .notif-text {
            padding-left: 16px;
            /* space for dot */
        }

        .notif-item.unread .notif-text::before {
            content: "";
            position: absolute;
            left: 8px;
            top: 22px;
            /* aligns with first line of text */
            width: 8px;
            height: 8px;
            background-color: #dc3545;
            border-radius: 50%;
        }
    </style>
</head>

<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="../../../../index.html">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fa fa-paw"></i>
                </div>
                <div class="sidebar-brand-text mx-3" style="color: yellow; text-transform: none;">SECASPI</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="../Dashboard/adminHomepage.php">
                    <i class="fa fa-home"></i>
                    <span>Homepage </span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- User Profile  -->
            <li class="nav-item">
                <a class="nav-link" href="../UserProfile/userProfileAdmin.php">
                    <i class="fas fa-user-alt"></i>
                    <span>User Profile</span></a>
            </li>

            <!-- Animal Profile -->
            <li class="nav-item">
                <a class="nav-link" href="../Animal/animalDetailsAdmin.php">
                    <i class="fas fa-paw"></i>
                    <span>Animal Profile</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="../Adoption/adoptionDetailsAdmin.php">
                    <i class="fas fa-calendar"></i>
                    <span>Adoption Management</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="../Visitation/visitationManagement.php">
                    <i class="fas fa-calendar"></i>
                    <span>Visitation Management</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="../Newsfeed/newsfeedManagement.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                        <path fill="currentColor" d="m18.13 12l1.26-1.26c.44-.44 1-.68 1.61-.74V9l-6-6H5c-1.11 0-2 .89-2 2v14a2 2 0 0 0 2 2h6v-1.87l.13-.13H5V5h7v7zM14 4.5l5.5 5.5H14zm5.13 9.33l2.04 2.04L15.04 22H13v-2.04zm3.72.36l-.98.98l-2.04-2.04l.98-.98c.19-.2.52-.2.72 0l1.32 1.32c.2.2.2.53 0 .72" />
                    </svg>
                    <span>Newsfeed Management</span></a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link" href="../Donation/donation.php">
                    <i class="fas fa-hand-holding-heart"></i>
                    <span>Donation Management</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="../Shop/shop.php">
                    <i class="fas fa-store"></i>
                    <span>Shop Management</span>
                </a>
            </li>

            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars" style="color: #CC7B60;"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle position-relative" href="#" id="alertsDropdown"
                                role="button" data-toggle="dropdown">
                                <i class="fas fa-bell fa-fw"></i>

                                <span class="badge badge-danger badge-counter d-none" id="notifCount">
                                    0
                                </span>
                            </a>

                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="alertsDropdown">
                                <h6 class="dropdown-header" style="color:black;">Notifications</h6>
                                <div id="notifItems"></div>
                                <a class="dropdown-item text-center small text-gray-500"
                                    href="#" data-toggle="modal" data-target="#allNotifModal">
                                    View All
                                </a>
                            </div>
                        </li>




                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo $firstName . ' ' . $lastName; ?></span>
                                <img class="img-profile rounded-circle"
                                    src="../../../../assets/img/uploads/profile/<?php
                                                                                echo htmlspecialchars($profileImage) . '?t=' . time();
                                                                                ?>"
                                    style="width:50px; height:50px; object-fit:cover;
                                        border: 3px solid #CC7B60;
                                        margin-left: 8px;">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="../AdminProfile/updateAdminDetails.php">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="../../../controllers/AuthController/logout.php">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>

                <div class="modal fade" id="allNotifModal" tabindex="-1">
                    <div class="modal-dialog  modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">All Notifications</h5>
                                <button type="button" class="btn-close btn-secondary btn" data-dismiss="modal">X</button>
                            </div>

                            <div class="modal-body" id="allNotifBody">
                                <?php
                                $query = "
                    SELECT *
                    FROM notifications
                    WHERE target = 'admin'
                    ORDER BY created_at DESC
                ";

                                $stmt = $conn->prepare($query);
                                $stmt->execute();
                                $res = $stmt->get_result();

                                if ($res->num_rows > 0) {
                                    while ($row = $res->fetch_assoc()) {
                                        echo '
                        <div class="notif-items p-3 border-bottom ' . ((int)$row['is_read'] === 0 ? 'unread' : '') . '">
                            <div class="fw-bold">
                                ' . htmlspecialchars_decode($row['message']) . '
                            </div>
                            <small class="text-muted">
                                ' . date("M d, Y h:i A", strtotime($row['created_at'])) . '
                            </small>
                        </div>';
                                    }
                                } else {
                                    echo '<div class="text-center text-muted">No notifications</div>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Bootstrap core JavaScript-->
                <script src="../../../../vendor/jquery/jquery.min.js"></script>
                <script src="../../../../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
                <script src="../../../../vendor/jquery-easing/jquery.easing.min.js"></script>
                <script src="../../../../js/sb-admin-2.min.js"></script>

                <script src="../../../../vendor/chart.js/Chart.min.js"></script>
                <script src="../../../../js/demo/chart-area-demo.js"></script>
                <script src="../../../../js/demo/chart-pie-demo.js"></script>
                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                <script>
                    function loadNotifications() {
                        $.ajax({
                            url: "../../../controllers/NotificationController/getNotifications.php",
                            method: "GET",
                            dataType: "json",
                            success: function(data) {

                                // Load notification list
                                $("#notifItems").html(data.html);

                                // Update bell counter
                                if (data.count > 0) {
                                    $("#notifCount")
                                        .text(data.count)
                                        .removeClass("d-none");
                                } else {
                                    $("#notifCount")
                                        .addClass("d-none");
                                }
                            },
                            error: function() {
                                console.error("Notification load failed");
                            }
                        });
                    }

                    // Initial load
                    loadNotifications();

                    // Refresh every 3 seconds
                    setInterval(loadNotifications, 3000);
                    $(document).on('click', '.notif-item', function() {
                        let id = $(this).data('id');

                        $.post("markAsRead.php", {
                            id
                        }, function() {
                            loadNotifications();
                        });
                    });
                </script>



</body>

</html>