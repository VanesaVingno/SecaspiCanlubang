<?php

require_once __DIR__ . '/../../../../config/connection.php';
include __DIR__ . '/../Dashboard/dashboardAdmin.php';


?>

<style>
/* ===== TABLE BASE ===== */
#usersTable {
    border: 1px solid #CC7B60;
    border-radius: 10px;
    overflow: hidden;
    background-color: #fff;
    width: 100%;
}

#usersTable thead {
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

#usersTable tbody tr:hover {
    background-color: rgba(204, 123, 96, 0.1); 
    transition: 0.2s ease-in-out;
}

#usersTable tbody tr:nth-child(even) {
    background-color: #f9f2f0;
}

/* ===== DATATABLE SEARCH ===== */
.dataTables_filter {
    width: 100%;
    margin-bottom: 10px;
}

.dataTables_filter label {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 8px;
}

.dataTables_filter input {
    border-radius: 5px;
    padding: 6px 10px;
    border: 1px solid #ccc;
    max-width: 220px;
}

/* ===== CARD ===== */
.card {
    margin-bottom: 40px;
}


@media (max-width: 768px) {

    #usersTable thead {
        display: none;
    }

    #usersTable,
    #usersTable tbody,
    #usersTable tr,
    #usersTable td {
        display: block;
        width: 100%;
    }

    #usersTable tr {
        margin-bottom: 15px;
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 12px;
        background: #fff;
    }

    /* Row format: Label : Value */
    #usersTable td {
        border: none;
        padding: 6px 0;
        display: flex;
        gap: 6px;
        font-size: 0.95rem;
    }

    #usersTable td::before {
        content: attr(data-label) " :";
        font-weight: 600;
        color: #CC7B60;
        min-width: 90px; /* keeps labels aligned */
        flex-shrink: 0;
    }
}

</style>


<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-header" style="background-color: #CC7B60; color: white;">
            <h3 class="mb-0">User Profile</h3>
        </div>
        <div class="card-body">
            <!-- Responsive wrapper -->
            <div class="table-responsive">
                <table id="usersTable" class="table table-hover align-middle nowrap" style="width:100%">
                    <thead style="background-color: #313030ff; color: white;">
                        <tr>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email Address</th>
                            <th>Contact No</th>
                            <th>Location</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">

<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>

<script>
function applyMobileLabels() {
    const headers = [];

    // Get table headers
    $('#usersTable thead th').each(function () {
        headers.push($(this).text().trim());
    });

    // Apply header text to each td
    $('#usersTable tbody tr').each(function () {
        $(this).find('td').each(function (index) {
            $(this).attr('data-label', headers[index] || '');
        });
    });
}

$(document).ready(function () {
    const table = $('#usersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "../../../models/fetchUser.php",
            type: "POST"
        },
        pageLength: 10,
        order: [[0, "asc"]],
        responsive: false, // IMPORTANT: disable DT responsive

        language: {
            search: "🔍 Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ users"
        },

        dom: '<"d-flex justify-content-between align-items-center mb-3"lf>rtip',

        // Apply labels after every draw (AJAX, paginate, search)
        drawCallback: function () {
            applyMobileLabels();
        }
    });
});
</script>

