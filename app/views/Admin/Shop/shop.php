<?php
include '../../../../config/connection.php';
include '../Dashboard/dashboardAdmin.php';

$products = mysqli_query($conn, "SELECT * FROM shop_products");
if (!$products) {
    die("Query Error: " . mysqli_error($conn));
}
?>

<style>
/* Product card */
.product-card {
  background:#fff;
  border-radius:14px;
  padding:10px;
  text-align:center;
  border:1px solid #f0e0d8;
  transition:.3s;
  display:flex;
  flex-direction:column;
}
.product-card:hover {
  transform:translateY(-5px);
  box-shadow:0 10px 25px rgba(204,123,96,.3);
}
.product-card img {
  width:100%;
  height:auto;
  max-height:250px;
  object-fit:cover;
  border-radius:10px;
  margin-bottom:10px;
}

.btn-update {
  background:#CC7B60;
  color:#fff;
  border-radius:8px;
  font-size:13px;
  padding:4px 10px;
   justify-content: center;
}
.btn-update:hover { background:#b66b52; }

.btn-delete {
  background:#f3f3f3;
  color:#CC7B60;
  border-radius:8px;
  font-size:13px;
  padding:4px 10px;
   justify-content: center;
}
.btn-delete:hover { background:#CC7B60; color:#fff; margin-left: 12px;}

.btn-small {
    width: 80px;
    padding: 5px 0;
    font-size: 12px;
}

.btn-update {
    margin-right: 12px;
}

.btn-shop {
    width: 70%;
    max-width: 220px;
    margin: 0 auto;
    padding: 6px 0;
    font-size: 13px;
}

.carousel-control-prev,
.carousel-control-next {
    display: none !important;
}


</style>

<div id="content-wrapper">
  <div class="container-fluid">
    <h3 class="fw-bold mb-4" style="color:#CC7B60;">Shop Management</h3>

    <!-- ADD BUTTON -->
    <button class="btn mb-4" style="background:#CC7B60;color:#fff;"
      data-bs-toggle="modal" data-bs-target="#addProduct">+ Add Product</button>

    <div class="row g-4">
      <?php if (mysqli_num_rows($products) == 0): ?>
        <div class="col-12">
          <div class="alert alert-warning">No products found. Click <b>Add Product</b>.</div>
        </div>
      <?php endif; ?>

      <?php while($row = mysqli_fetch_assoc($products)): ?>
      <div class="col-md-4 col-sm-6">
        <div class="product-card">
          <?php 
            $images = json_decode($row['images'], true);
          ?>
          <?php if(!empty($images)): ?>
          <div id="carouselProduct<?php echo $row['id']; ?>" class="carousel slide mb-2" data-bs-ride="carousel">
            <div class="carousel-inner">
              <?php foreach($images as $index => $img): ?>
                <div class="carousel-item <?php echo $index==0?'active':''; ?>">
                  <img src="/assets/img/shop/<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                </div>
              <?php endforeach; ?>
            </div>
            <?php if(count($images) > 1): ?>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselProduct<?php echo $row['id']; ?>" data-bs-slide="prev">
              <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselProduct<?php echo $row['id']; ?>" data-bs-slide="next">
              <span class="carousel-control-next-icon"></span>
            </button>
            <?php endif; ?>
          </div>
          <?php endif; ?>

          <h6 class="mt-2"><?php echo htmlspecialchars($row['name']); ?></h6>
          <p><?php echo htmlspecialchars($row['description']); ?></p>
          <?php if(!empty($row['link'])): ?><a href="<?php echo htmlspecialchars($row['link']); ?>"
               target="_blank"
               class="btn btn-update btn-shop mb-3">
               Shop Now
            </a>

          <?php endif; ?>

       <div class="d-flex justify-content-center mt-2">
    <button class="btn btn-update btn-small me-3"
        data-bs-toggle="modal"
        data-bs-target="#edit<?php echo $row['id']; ?>">
        Update
    </button>

  <a href="#"
   class="btn btn-delete btn-small ms-3 btn-delete-product"
   data-id="<?php echo $row['id']; ?>">
   Delete
</a>
</div>


        </div>
      </div>

      <!-- UPDATE MODAL -->
      <div class="modal fade" id="edit<?php echo $row['id']; ?>">
        <div class="modal-dialog modal-dialog-centered">
          <form method="POST" enctype="multipart/form-data" action="../../../controllers/ShopController/update.php" class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Update <?php echo htmlspecialchars($row['name']); ?></h5>
              <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
              <input type="text" name="name" class="form-control mb-2" value="<?php echo htmlspecialchars($row['name']); ?>" required>
              <textarea name="description" class="form-control mb-2" required><?php echo htmlspecialchars($row['description']); ?></textarea>
              <input type="url" name="link" class="form-control mb-2" placeholder="Shopee Link" value="<?php echo htmlspecialchars($row['link']); ?>">
              <label>Replace Images (optional)</label>
              <input type="file" name="images[]" class="form-control" multiple>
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
<div class="modal fade" id="addProduct">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" enctype="multipart/form-data" action="../../../controllers/ShopController/add.php" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Product</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="text" name="name" class="form-control mb-2" placeholder="Product Name" required>
        <textarea name="description" class="form-control mb-2" placeholder="Product Description" required></textarea>
        <input type="url" name="link" class="form-control mb-2" placeholder="Shopee Link" required>
        <input type="file" name="images[]" class="form-control" multiple required>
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
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".btn-delete-product").forEach(button => {
        button.addEventListener("click", function (e) {
            e.preventDefault();

            const productId = this.dataset.id;
            const deleteUrl = "../../../controllers/ShopController/delete.php?id=" + productId;

            Swal.fire({
                title: 'Are you sure?',
                text: "This product will be permanently deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#CC7B60',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = deleteUrl;
                }
            });
        });
    });
});
</script>


