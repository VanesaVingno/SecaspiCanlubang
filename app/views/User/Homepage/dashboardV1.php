 <?php
include '../../../../config/connection.php';
session_start();

$userType = $_SESSION['type'];
if ($userType != 'user') {
    header('location: ../../../controllers/AuthController/login.php');

    exit();
}

$userId = $_SESSION['userId'];
$firstName = '';
$lastName  = '';
$profileImage = 'user.png';

$query = "SELECT firstName, lastName, profileImage FROM users WHERE userId = ?";
$stmt = mysqli_prepare($conn, $query);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $userId);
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
    WHERE n.userId = ? AND n.target = 'user'
    ORDER BY n.created_at DESC
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$notifications = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>

    <link href="../../../../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="../../../../assets/css/sb-admin-2.css" rel="stylesheet">
    <link href="../../../../assets/css/style.css" rel="stylesheet">
    <link href="../../../../assets/css/homepage.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">


    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<style>
    /* NOTIFICATION BELL */
.notif-wrapper {
    position: relative;
    margin-right: 20px;
}

.notif-bell {
    cursor: pointer;
    position: relative;
    font-size: 20px;
    color: #555;
}

.notif-count {
    position: absolute;
    top: -6px;
    right: -8px;
    background: red;
    color: #fff;
    font-size: 11px;
    padding: 2px 6px;
    border-radius: 50%;
    display: none;
}

/* DROPDOWN */
.notif-dropdown {
    position: absolute;
    right: 0;
    top: 35px;
    width: 320px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.15);
    display: none;
    z-index: 999;
}

.notif-header {
    padding: 12px;
    font-weight: bold;
    border-bottom: 1px solid #eee;
}

.notif-list {
    max-height: 300px;
    overflow-y: auto;
    list-style: none;
    margin: 0;
    padding: 0;
}

.notif-list li {
    padding: 10px 12px;
    border-bottom: 1px solid #f0f0f0;
    font-size: 14px;
}

.notif-list li.unread {
    background: #f5f8ff;
    font-weight: 600;
}

.notif-list li small {
    display: block;
    color: #888;
    font-size: 11px;
}

.notif-list li.empty {
    text-align: center;
    color: #aaa;
}

.notif-item {
    cursor: pointer;
}

.notif-item.unread {
    background: #eef3ff;
}


</style>

<body id="page-top">

    <div id="wrapper">
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="../../../../index.html">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fa fa-paw"></i>
                </div>
                <div class="sidebar-brand-text mx-3" style="color: yellow; text-transform: none;">SECASPI</div>
            </a>

            <hr class="sidebar-divider my-0">
            <li class="nav-item">
                <a class="nav-link" href="../Homepage/dashboardV2.php">
                    <i class="fa fa-home"></i>
                    <span>Homepage</span></a>
            </li>
            <hr class="sidebar-divider">
            <li class="nav-item">
                <a class="nav-link" href="../Animals/animalProfileV2.php">
                    <i class="fas fa-paw"></i>
                    <span>Animal Profile</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="../Adoption/adoptionHistory.php">
                    <i class="fas fa-calendar"></i>
                    <span>Adoption History</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="../Appointment/appointment.php">
                    <i class="fas fa-calendar"></i>
                    <span>Appointment Schedule</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="../Donation/donation2.php">
                    <i class="fas fa-hand-holding-usd"></i>
                    <span>Send Your Donations</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="../Shop/shop.php">
                    <i class="fa fa-shopping-cart"></i>
                    <span>Shop Now</span></a>
            </li>

            <div class="text-center d-md-inline d-block">
                <button class="rounded-circle border-0" id="sidebarToggle">
                    <!-- <i class="fa fa-bars"></i> -->
                </button>
            </div>

        </ul>

        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <nav class="navbar navbar-expand navbar-light bg-white topbar fixed-top shadow">

                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
               <ul class="navbar-nav ml-auto">
                   <li class="nav-item notif-wrapper">
    <div class="notif-bell" id="notifBell">
        <i class="fa-solid fa-bell"></i>
        <span class="notif-count" id="notifCount">0</span>
    </div>

    <div class="notif-dropdown" id="notifDropdown">
        <div class="notif-header">Notifications</div>
        <ul class="notif-list" id="notifItems">
            <li class="empty">No notifications</li>
        </ul>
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
                                <a class="dropdown-item" href="../Profile/userProfileV2.php">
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
                <!-- End of Topbar -->

                <!-- AI CARD INFO -->
                <div id="chat-head"><i class="fas fa-paw"></i></div>

                <div id="ai-pet-recommender">
                    <div id="ai-pet-recommender-header">
                        🐶🐱 Paw-sonality Matcher
                        <span id="ai-close-btn">&times;</span>
                    </div>

                    <div id="ai-messages">
                        <div class="ai-message" style="background-color:white;"><em>“Describe your dream pet — I’ll help you meet them!”🐶🐱</em></div>
                    </div>

                    <div id="ai-input-area">
                        <input id="ai-input" placeholder="Type here...">
                        <button id="ai-send-btn">➤</button>
                    </div>
                </div>
                
                <!-- AOS JS -->
                <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
                <script>
                    AOS.init();
                </script>
                <script>
                    setInterval(() => {
                        $.ajax({
                            url: "../../../controllers/NotificationController/getNotifications_user.php",
                            method: "GET",
                            success: function(response) {
                                let data = JSON.parse(response);
                                $("#notifItems").html(data.html);
                                $("#notifCount").text(data.count);
                            }
                        });
                    }, 3000);
                </script>
                <script>
                    const head = document.getElementById("chat-head");
                    const panel = document.getElementById("ai-pet-recommender");
                    const closeBtn = document.getElementById("ai-close-btn");
                    const sendBtn = document.getElementById("ai-send-btn");
                    const input = document.getElementById("ai-input");
                    const box = document.getElementById("ai-messages");

                    head.onclick = () => panel.style.display = "flex";
                    closeBtn.onclick = () => panel.style.display = "none";

                    function addBubble(text, type) {
                        const div = document.createElement("div");
                        div.className = `message ${type}`;

                        // If output contains HTML card
                        if (text.includes("<div") || text.includes("<p>")) {
                            div.innerHTML = text;
                        } else {
                            // Convert line breaks & markdown style
                            let formatted = text
                                .replace(/\*\*(.*?)\*\*/g, "<strong>$1</strong>") // bold
                                .replace(/\n/g, "<br>"); // new lines

                            div.innerHTML = formatted;
                        }

                        box.appendChild(div);
                        box.scrollTop = box.scrollHeight;
                    }

                    // send message
                    async function send() {
                        let msg = input.value.trim();
                        if (!msg) return;
                        addBubble(msg, "user-message");
                        input.value = "";

                        let load = document.createElement("div");
                        load.className = "typing";
                        load.innerHTML = "<span></span><span></span><span></span>";
                        box.appendChild(load);
                        box.scrollTop = box.scrollHeight;

                        let res = await fetch('../../../models/petMatching.php', {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json"
                            },
                            body: JSON.stringify({
                                message: msg
                            })
                        }).then(r => r.json()).catch(() => ({
                            reply: "Error connecting 🥲"
                        }));

                        load.remove();
                        addBubble(res.reply, "ai-message");
                    }

                    sendBtn.onclick = send;
                    input.addEventListener("keypress", e => e.key === "Enter" && send());
                </script>

                <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        document.body.classList.add("fade-in");
                    });
                </script>
                <script>
                    const navLinks = document.querySelectorAll('.sidebar .nav-link');

                    navLinks.forEach(link => {
                        link.addEventListener('click', function() {
                            navLinks.forEach(l => l.classList.remove('active'));
                            this.classList.add('active');
                        });
                    });
                    window.addEventListener('DOMContentLoaded', () => {
                        const currentPath = window.location.pathname;
                        navLinks.forEach(link => {
                            if (link.getAttribute('href') === currentPath) {
                                link.classList.add('active');
                            }
                        });
                    });
                </script>

                <script src="../../../../vendor/jquery/jquery.min.js"></script>
                <script src="../../../../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
                <script src="../../../../vendor/jquery-easing/jquery.easing.min.js"></script>
                <script src="../../../../assets/js/sb-admin-2.min.js"></script>
                <script src="../../../../vendor/chart.js/Chart.min.js"></script>

                <script src="../../../../assets/js/demo/chart-area-demo.js"></script>
                <script src="../../../../assets/js/demo/chart-pie-demo.js"></script>

          
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const sendBtn = document.getElementById('ai-send-btn');
                        const userInput = document.getElementById('ai-input');
                        const messagesDiv = document.getElementById('ai-messages');

                        function addMessage(sender, text) {
                            const messageDiv = document.createElement('div');
                            messageDiv.classList.add('message', sender === 'user' ? 'user-message' : 'ai-message');
                            messageDiv.innerHTML = text;
                            messagesDiv.appendChild(messageDiv);
                            messagesDiv.scrollTop = messagesDiv.scrollHeight;
                        }

                        sendBtn.addEventListener('click', function() {
                            const message = userInput.value.trim();
                            if (message === '') return;

                            addMessage('user', message);
                            userInput.value = '';

                            const typingDiv = document.createElement('div');
                            typingDiv.classList.add('typing');
                            typingDiv.innerHTML = '<span>.</span><span>.</span><span>.</span>';
                            messagesDiv.appendChild(typingDiv);
                            messagesDiv.scrollTop = messagesDiv.scrollHeight;

                            fetch('../../../models/petMatching.php', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json'
                                    },
                                    body: JSON.stringify({
                                        message: message
                                    })
                                })
                                .then(response => response.json())
                                .then(data => {
                                    typingDiv.remove();
                                    addMessage('ai', data.reply || 'Walang natanggap na sagot mula sa AI');
                                })
                                .catch(err => {
                                    typingDiv.remove();
                                    addMessage('ai', 'Server Error: ' + err.message);
                                });
                        });

                        userInput.addEventListener('keypress', function(e) {
                            if (e.key === 'Enter') {
                                e.preventDefault();
                                sendBtn.click();
                            }
                        });
                    });
                </script>
                <script>
                    setInterval(() => {
                        $.ajax({
                            url: "../../../controllers/NotificationController/getNotifications_user.php",
                            method: "GET",
                            success: function(response) {
                                let data = JSON.parse(response);
                                $("#notifItems").html(data.html);
                                $("#notifCount").text(data.count);
                    
                                if(data.count == 0){
                                    $("#notifCount").hide();
                                } else {
                                    $("#notifCount").show();
                                }
                            }
                        });
                    }, 3000);
</script>
<script>
document.getElementById("notifBell").addEventListener("click", function (e) {
    e.stopPropagation();
    const dropdown = document.getElementById("notifDropdown");
    dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
});

document.addEventListener("click", function () {
    document.getElementById("notifDropdown").style.display = "none";
});
</script>

<script>
function loadNotifications() {
    $.ajax({
        url: "../../../controllers/NotificationController/getNotifications_user.php",
        method: "GET",
        success: function (res) {
            let data = JSON.parse(res);

            $("#notifItems").html(data.html);

            if (data.count > 0) {
                $("#notifCount").text(data.count).show();
            } else {
                $("#notifCount").hide();
            }
        }
    });
}

// CLICK → MARK AS READ
$(document).on("click", ".notif-item.unread", function () {
    let notif = $(this);
    let id = notif.data("id");

    $.post(
        "../../../controllers/NotificationController/markAsRead.php",
        { id: id },
        function () {
            notif.removeClass("unread");
            loadNotifications(); // refresh count
        }
    );
});

loadNotifications();
setInterval(loadNotifications, 3000);
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>                            