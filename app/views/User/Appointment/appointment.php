<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include __DIR__ . '/../../../../config/connection.php';
include '../Homepage/dashboardV1.php';



$firstName = '';
$lastName = '';

$userId = $_SESSION['userId'] ?? 0;

// --- Fetch user name safely ---
if (isset($conn) && $userId > 0) {
    $stmtUser = $conn->prepare("SELECT firstName, lastName FROM users WHERE userId = ?");
    if ($stmtUser) {
        $stmtUser->bind_param("i", $userId);
        if ($stmtUser->execute()) {
            $stmtUser->bind_result($fn, $ln);
            if ($stmtUser->fetch()) {
                $firstName = $fn;
                $lastName  = $ln;
            }
        } else {
        }
        $stmtUser->close();
    } else {
    }
}

$sched_res = [];
if (isset($conn) && $userId > 0) {
    $stmtSched = $conn->prepare("SELECT * FROM schedule_list WHERE userId = ? ORDER BY created_at DESC");
    if ($stmtSched) {
        $stmtSched->bind_param("i", $userId);
        if ($stmtSched->execute()) {
            $result = $stmtSched->get_result();
            while ($row = $result->fetch_assoc()) {
                $row['sdate'] = date("F d, Y h:i A", strtotime($row['start_datetime']));
                $row['edate'] = date("F d, Y h:i A", strtotime($row['end_datetime']));
                $sched_res[$row['id']] = $row;
            }
        } else {
        }
        $stmtSched->close();
    } else {
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scheduling</title>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>
    <link rel="stylesheet" href="../../../../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../../../assets/fullcalendar/lib/main.min.css">
    <script src="../../../../assets/js/jquery-3.6.0.min.js"></script>
    <script src="../../../../assets/js/bootstrap.min.js"></script>
    <script src="../../../../assets/fullcalendar/lib/main.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="../../../../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="../../../../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="../../../../assets/css/sb-admin-2.css" rel="stylesheet"> 
    <link href="../../../../assets/css/style.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .badge {
            padding: 5px 10px;
            color: white;
            border-radius: 5px;
        }

        .badge-pending {
            background-color: yellow;
            color: black;
        }

        .badge-approved {
            background-color: green;
        }

        .badge-disapproved {
            background-color: red;
        }

        .schedule-message {
            font-size: 1.1rem;
            font-weight: 300;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            color: #000000ff;
            text-align: center;
            margin-top: 15px;
        }

        .schedule-message .icon {
            font-size: 1.3rem;
            margin-left: 8px;
        }

        @media (max-width: 768px) {
            #page-container {
                margin-bottom: 80px;
            }

            #calendar {
                min-height: 400px;
            }
        }

#content-wrapper {
    margin-left: 225px;
    margin-top: 70px; 
    padding: 12px;
    height: calc(100vh - 70px);
    overflow: hidden;
}
@media (max-width: 768px) {
    #content-wrapper {
        margin-left: 0;
        height: auto;
        overflow: visible;
    }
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

        #content-wrapper {
            margin-left: 225px;
            height: 100vh;
            overflow-y: auto;
            margin-left: 240px;
            padding: 20px;
            min-height: 100vh;
            margin-top: 80px;
            margin-left: 225px !important;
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
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            z-index: 1000;

        }

        .card-header {
            background-color: #CC7B60 !important;
            font-weight: 600;
        }

        .card-header * {
            color: #ffffff !important;
        }

        .fc .fc-toolbar .fc-button {
            background-color: #CC7B60 !important;
            color: #ffffff !important;
            border: none !important;
            font-weight: 500;
            border-radius: 5px;
            padding: 6px 12px;
            transition: background-color 0.3s ease;
        }

        .fc .fc-toolbar .fc-button:hover {
            background-color: #CC7B60 !important;
            color: #ffffff !important;
        }

        .fc .fc-toolbar .fc-button.fc-button-active {
            background-color: #c94e25ff !important;
            color: #ffffff !important;
            font-weight: 600;
        }
        
        @media (max-width: 576px) {
    #calendar {
        height: 300px;
    }

    .fc-toolbar-title {
        font-size: 0.95rem;
    }

    .fc .fc-button {
        padding: 4px 6px;
        font-size: 0.8rem;
    }
}

.action-buttons {
    margin-bottom: 25px;    
}

.action-buttons .btn {
    margin: 6px 8px;         
}

.calendar-card {
    max-width: 780px;
    margin: 0 auto;
}

.calendar-card .card-header {
    padding: 8px 12px;
}

.calendar-card .card-body {
    padding: 6px;
}


        
#calendar {
    width: 100%;
    max-width: 760px;   
    height: auto;
    min-height: 360px; 
    margin: 0 auto;    
}

@media (max-width: 768px) {
    #calendar {
        min-height: 400px;
    }

    .fc-toolbar {
        flex-direction: column;
        gap: 10px;
    }

    .fc-toolbar-title {
        font-size: 1.1rem;
        text-align: center;
    }
}

    </style>
</head>

<body id="page-top">
    <div class="container-fluid py-4" id="page-container">
        <div class="row align-items-stretch">
            <div class="d-flex flex-wrap justify-content-center action-buttons">
                <button class="btn btn-primary action-btn"
                    style="background:#CC7B60;border:none"
                    data-bs-toggle="modal"
                    data-bs-target="#scheduleModal">
                    <i class="fas fa-calendar-plus"></i> Add Schedule
                </button>
            
                <button class="btn btn-outline-primary action-btn"
                    style="border-color:#CC7B60;color:#CC7B60"
                    data-bs-toggle="modal"
                    data-bs-target="#mySchedulesModal">
                    <i class="fas fa-list"></i> My Schedules
                </button>
            </div>


            <div class="col-12">
                <div class="card shadow border-0 rounded-3 calendar-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Appointment Calendar</h5>
                    </div>
                    <div class="card-body p-2">
                        <div id="calendar"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    
<!-- My Schedules Modal -->
<div class="modal fade" id="mySchedulesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-list"></i> My Schedules
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-3">
                <div class="table-responsive">
                   <table id="mySchedulesTable"
       class="table table-bordered table-striped align-middle nowrap"
       style="width:100%">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Purpose</th>
                                <th>Description</th>
                                <th>Start</th>
                                <th>End</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($sched_res)): ?>
                                <?php $i = 1; foreach ($sched_res as $row): ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><?= htmlspecialchars($row['title']) ?></td>
                                        <td><?= htmlspecialchars($row['description']) ?></td>
                                        <td><?= $row['sdate'] ?></td>
                                        <td><?= $row['edate'] ?></td>
                                        <td>
                                            <?php if ($row['status'] == 'Approved'): ?>
                                                <span class="badge bg-success">Approved</span>
                                            <?php elseif ($row['status'] == 'Disapproved'): ?>
                                                <span class="badge bg-danger">Disapproved</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <button 
                                                class="btn btn-sm btn-danger deleteScheduleBtn"
                                                data-id="<?= $row['id'] ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>

                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        No schedules found.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>

    <!-- Schedule Form Modal -->
<div class="modal fade" id="scheduleModal" tabindex="-1" aria-labelledby="scheduleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="scheduleModalLabel">Schedule Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form action="../../../controllers/AppointmentController/save_schedule.php" method="post" id="schedule-form">
                    <input type="hidden" name="id">
                    <input type="hidden" name="userId" value="<?php echo $userId; ?>">

                    <!-- PURPOSE -->
                    <div class="form-group mb-2">
                        <label class="control-label">Purpose</label>
                        <select class="form-control form-control-sm rounded-0" name="purpose" id="purpose" required>
                            <option value="" disabled selected>Select purpose</option>
                            <option value="Volunteer">Volunteer</option>
                            <option value="Donate">Donate</option>
                            <option value="Visit">Visit</option>
                            <option value="Adopt">Adopt</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>

                    <!-- OTHERS SPECIFY -->
                    <div class="form-group mb-2 d-none" id="otherPurposeDiv">
                        <label class="control-label">Please specify</label>
                        <input type="text" class="form-control form-control-sm rounded-0" name="other_purpose" id="other_purpose">
                    </div>

                    <!-- DESCRIPTION -->
                    <div class="form-group mb-2">
                        <label class="control-label">Description</label>
                        <textarea rows="3" class="form-control form-control-sm rounded-0" name="description" required></textarea>
                    </div>

                    <!-- START -->
                    <div class="form-group mb-2">
                        <label class="control-label">Start</label>
                        <input type="datetime-local" class="form-control form-control-sm rounded-0" name="start_datetime" id="start_datetime" required>
                    </div>

                    <!-- END -->
                    <div class="form-group mb-2">
                        <label class="control-label">End</label>
                        <input type="datetime-local" class="form-control form-control-sm rounded-0" name="end_datetime" id="end_datetime" required>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button class="btn btn-primary" type="submit" form="schedule-form">
                    <i class="fa fa-save"></i> Save
                </button>
            </div>
        </div>
    </div>
</div>

    <!-- Bootstrap core JavaScript -->
    <script src="../../../../vendor/jquery/jquery.min.js"></script>
    <script src="../../../../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../../../../vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="../../../../vendor/chart.js/Chart.min.js"></script>
    <script src="../../../../assets/js/demo/chart-area-demo.js"></script>
    <script src="../../../../assets/js/demo/chart-pie-demo.js"></script>
    <script src="../../../../assets/js/main.js"></script>
    <!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

    <script>
        var scheds = $.parseJSON('<?= json_encode($sched_res) ?>')
    </script>

    <script>
        function setBadgeAndStatus(status) {
            var badge = document.getElementById('badge');

            badge.classList.remove('bg-success', 'bg-danger', 'bg-warning');

            if (status === "Approved") {
                badge.textContent = "Approved";
                badge.classList.add('bg-success');
                statusText.textContent = "Approved";
            } else if (status === "Disapproved") {
                badge.textContent = "Disapproved";
                badge.classList.add('bg-danger');
                statusText.textContent = "Disapproved";
            } else {
                badge.textContent = "Pending";
                badge.classList.add('bg-warning');
                statusText.textContent = "Pending";
            }
        }


        var calendar;
        var Calendar = FullCalendar.Calendar;
        var events = [];
        $(function() {
            if (!!scheds) {
                Object.keys(scheds).map(k => {
                    var row = scheds[k]
                    events.push({
                        id: row.id,
                        title: row.title,
                        start: row.start_datetime,
                        end: row.end_datetime,
                        status: row.status
                    });
                })
            }
            var date = new Date()
            var d = date.getDate(),
                m = date.getMonth(),
                y = date.getFullYear()

            calendar = new Calendar(document.getElementById('calendar'), {
                headerToolbar: {
                    left: 'prev,next today',
                    right: 'dayGridMonth,dayGridWeek,list',
                    center: 'title',
                },
                selectable: true,
                events: events,
                eventClick: function(info) {
                    var _details = $('#event-details-modal');
                    var id = info.event.id;

                    if (!!scheds[id]) {
                        setBadgeAndStatus(info.event.extendedProps.status);
                        _details.find('#purpose').text(scheds[id].title);
                        _details.find('#description').text(scheds[id].description);
                        _details.find('#start').text(scheds[id].sdate);
                        _details.find('#end').text(scheds[id].edate);
                        _details.find('#edit,#delete').attr('data-id', id);
                        _details.modal('show');
                    } else {
                        alert("Event is undefined");
                    }
                },
                eventDidMount: function(info) {
                    // Do Something after events mounted
                },
                editable: true
            });

            calendar.render();

            // Form reset listener
            $('#schedule-form').on('reset', function() {
                $(this).find('input:hidden').val('')
                $(this).find('input:visible').first().focus()
            })

            // Edit Button
            $('#edit').click(function() {
                var id = $(this).attr('data-id')
                if (!!scheds[id]) {
                    var _form = $('#schedule-form')
                    console.log(String(scheds[id].start_datetime), String(scheds[id].start_datetime).replace(" ", "\\t"))
                    _form.find('[name="id"]').val(id)
                    _form.find('[name="userId"]').val(userId)
                    _form.find('[name="purpose"]').val(scheds[id].title)
                    _form.find('[name="description"]').val(scheds[id].description)
                    _form.find('[name="start_datetime"]').val(String(scheds[id].start_datetime).replace(" ", "T"))
                    _form.find('[name="end_datetime"]').val(String(scheds[id].end_datetime).replace(" ", "T"))
                    $('#event-details-modal').modal('hide')
                    _form.find('[name="title"]').focus()
                } else {
                    alert("Event is undefined");
                }
            })
        })
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(event) {
            event.preventDefault();
            var url = event.currentTarget.getAttribute('href');

            Swal.fire({
                title: 'Are you sure?',
                text: "This appointment will be permanently deleted.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        }
    </script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const purposeSelect = document.getElementById("purpose");
    const otherDiv = document.getElementById("otherPurposeDiv");
    const otherInput = document.getElementById("other_purpose");

    purposeSelect.addEventListener("change", function () {
        if (this.value === "Others") {
            otherDiv.classList.remove("d-none");
            otherInput.required = true;
        } else {
            otherDiv.classList.add("d-none");
            otherInput.required = false;
            otherInput.value = "";
        }
    });

    const startInput = document.getElementById("start_datetime");
    const endInput   = document.getElementById("end_datetime");

    // 👉 Minimum date = bukas (disable today & past)
    const minDate = new Date();
    minDate.setDate(minDate.getDate() + 1);
    minDate.setSeconds(0, 0);

    const minDateTime = minDate.toISOString().slice(0, 16);

    startInput.min = minDateTime;
    endInput.min   = minDateTime;
    startInput.addEventListener("change", function () {
        endInput.min = this.value;

        if (endInput.value && endInput.value < this.value) {
            endInput.value = this.value;
        }
    });
});
</script>
<script>
$(document).ready(function () {
    $('#mySchedulesTable').DataTable({
        responsive: true,
        pageLength: 5, 
        lengthChange: false,
        ordering: true,
        searching: true,
        info: true,
        language: {
            search: "Search:",
            paginate: {
                next: "Next",
                previous: "Prev"
            },
            emptyTable: "No schedules available"
        }
    });
});
</script>

<script>
$(document).on('click', '.deleteScheduleBtn', function () {
    let scheduleId = $(this).data('id');

    Swal.fire({
        title: 'Delete Schedule?',
        text: "This action cannot be undone.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href =
                "../../../controllers/AppointmentController/delete_schedule.php?id=" + scheduleId;
        }
    });
});
</script>

</body>

</html>