 <?php
include '../../../../config/connection.php';
include '../Dashboard/dashboardAdmin.php';

$qrs = mysqli_query($conn, "SELECT * FROM donation_qr");
if (!$qrs) {
    die("Query Error: " . mysqli_error($conn));
}
?>

<style>
.qr-card {
  background:#fff;
  border-radius:10px;
padding: 15px;  
  text-align:center;
  border:1px solid #f0e0d8;
  transition:.3s;
  justify-content: center; 
 max-width: 350px; 
  margin: auto; 
}

.qr-card:hover {
  transform:translateY(-5px);
  box-shadow:0 10px 25px rgba(204,123,96,.3);
}
.qr-card img {
  max-width:260px;
}


.row.g-4 {
  justify-content: center;
}

.row.g-4 {
  --bs-gutter-x: 1rem;
  --bs-gutter-y: 1rem;
}

.btn-update {
  background:#CC7B60;
  color:#fff;
  border-radius:8px;
}
.btn-update:hover {
  background:#b66b52;
}
.btn-delete {
  background:#f3f3f3;
  color:#CC7B60;
  border-radius:8px;
}
.btn-delete:hover {
  background:#CC7B60;
  color:#fff;
}

.qr-card .btn-group {
  display: flex;
  justify-content: center; 
  gap: 10px; 
  margin-top: 15px;
}

.btn-update {
  background:#CC7B60;
  color:#fff;
  border-radius:8px;
  flex: 1; 
  max-width: 100px; 
}

/* Delete Button */
.btn-delete {
  background:#f3f3f3;
  color:#CC7B60;
  border-radius:8px;
  flex: 1;
  max-width: 100px;
}

/* Hover effects */
.btn-update:hover {
  background:#b66b52;
}

.btn-delete:hover {
  background:#CC7B60;
  color:#fff;
}

</style>

<div id="content-wrapper">
  <div class="container-fluid">

    <h3 class="fw-bold mb-4" style="color:#CC7B60;">Donation QR Management</h3>

    <!-- ADD BUTTON -->
    <button class="btn mb-4"
      style="background:#CC7B60;color:#fff;"
      data-bs-toggle="modal"
      data-bs-target="#addQR">
      + Add Donation QR
    </button>

    <div class="row g-4">

      <?php if (mysqli_num_rows($qrs) == 0): ?>
        <div class="col-12">
          <div class="alert alert-warning">
            No Donation QR found. Click <b>Add Donation QR</b>.
          </div>
        </div>
      <?php endif; ?>

      <?php while($row = mysqli_fetch_assoc($qrs)): ?>
      <div class="col-md-4 col-sm-6">
        <div class="qr-card">
          <img src="/assets/img/donation/<?php echo htmlspecialchars($row['image']); ?>" alt="QR Image">

          <h6 class="mt-2"><?php echo $row['method']; ?></h6>

          <div class="d-flex gap-2 mt-3">
            <div class="btn-group">
                <button class="btn btn-update"
                  data-bs-toggle="modal"
                  data-bs-target="#edit<?php echo $row['id']; ?>">
                  Update
                </button>
            
                <a href="../../../controllers/DonationController/delete.php?id=<?php echo $row['id']; ?>"
                   class="btn btn-delete">
                   Delete
                </a>
            </div>
          </div>
        </div>
      </div>

      <!-- UPDATE MODAL -->
      <div class="modal fade" id="edit<?php echo $row['id']; ?>">
        <div class="modal-dialog modal-dialog-centered">
          <form method="POST" enctype="multipart/form-data"
            action="../../../controllers/DonationController/update.php"
            class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Update <?php echo $row['method']; ?></h5>
              <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
              <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
              <input type="file" name="qr_image" class="form-control" required>
            </div>

            <div class="modal-footer">
              <button class="btn btn-update">Save</button>
            </div>
          </form>
        </div>
      </div>

      <?php endwhile; ?>
    </div>
  </div>
</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addQR">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" enctype="multipart/form-data"
      action="../../../controllers/DonationController/add.php"
      class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Donation QR</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="text" name="method" class="form-control mb-3"
          placeholder="Payment Method (GCash, BPI, etc.)" required>
        <input type="file" name="qr_image" class="form-control" required>
      </div>

      <div class="modal-footer">
        <button class="btn btn-update">Add</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.querySelectorAll('.btn-delete').forEach(function(button) {
  button.addEventListener('click', function(e) {
    e.preventDefault(); 
    const link = this.getAttribute('href');

    Swal.fire({
      title: 'Are you sure?',
      text: "You won't be able to revert this!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#CC7B60',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = link;
      }
    });
  });
});
</script>
<script>
const urlParams = new URLSearchParams(window.location.search);
const status = urlParams.get('status');

if(status === 'added') {
  Swal.fire({
    icon: 'success',
    title: 'Donation QR Added!',
    showConfirmButton: false,
    timer: 1500
  });
} else if(status === 'updated') {
  Swal.fire({
    icon: 'success',
    title: 'Donation QR Updated!',
    showConfirmButton: false,
    timer: 1500
  });
} else if(status === 'deleted') {
  Swal.fire({
    icon: 'success',
    title: 'Donation QR Deleted!',
    showConfirmButton: false,
    timer: 1500
  });
}
</script>



    