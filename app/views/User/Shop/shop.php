<?php    
include '../../../../config/connection.php'; 
include '../Homepage/dashboardV1.php';

$products = mysqli_query($conn, "SELECT * FROM shop_products WHERE status=1");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shop Now</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* text-decoration: none;
      display: inline-block;
      transition: 0.3s ease; */
       
        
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
    .sidebar.collapsed ~ #content-wrapper {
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
        margin-left: 0 !important;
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
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      z-index: 1000; 
        
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f9f9; 
      color: #333;
      margin: 0;
      padding: 0;
    }

  

    /* Hero Section */
  .hero {
  text-align: center;
  padding: 10px 5px; /* bawasan ang taas */
  color: #2a2a2aff;
}

.hero h1 {
  font-size: 2rem; 
  font-weight: 600;
  margin-bottom: 3px; 
}

.hero p {
  font-size: 1rem;
  max-width: 500px;
  margin: 0 auto;
  line-height: 1.2;
}


    /* Product Grid */
    .shop-section {
      padding: 60px 20px;
    }
    .product-card {
      background: #ffffff;
      border-radius: 12px;
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      border: 2px solid #CBCBCB; /* soft  border */
    }
    .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.4);
    }

    /* Carousel image */
    .carousel-inner {
      aspect-ratio: 1 / 1;
      overflow: hidden;
    }
    .carousel-inner img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .product-card-body {
      padding: 18px 15px;
      text-align: center;
    }
    .product-card-body h5 {
      font-weight: 700 !important;
      margin-bottom: 8px;
      font-size: 1.1rem;
      color: #007b7f; /* dark teal */
    }
    .product-card-body p {
      font-size: 0.9rem;
      color: #555;
      margin-bottom: 12px;
    }

    /* Buttons */
    .btn-buy {
      background-color: #E07A5F; /* teal button */
      color: #fff;
      border-radius: 8px;
      padding: 8px 18px;
      font-weight: 600;
      border: none;
      text-decoration: none;
      display: inline-block;
      transition: 0.3s ease;
    }
    .btn-buy:hover {
      background-color:#F5C9B0 ;
      color: #fff;
      text-decoration: none;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .hero h1 {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>

<!-- HERO SECTION -->
<section class="hero">
  <h1>Shop with Heart</h1>
  <p>Every purchase supports our rescued pets at SECASPI. Thank you for helping our furry friends!</p>
</section>

<section class="shop-section container">
  <div class="row g-4">
    <?php while($row = mysqli_fetch_assoc($products)): 
        $images = json_decode($row['images'], true);
    ?>
    <div class="col-md-4 col-sm-6">
      <div class="product-card">
        <div id="carouselProduct<?php echo $row['id']; ?>" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <?php foreach($images as $index => $img): ?>
            <div class="carousel-item <?php echo $index==0?'active':''; ?>">
              <img src="/assets/img/shop/<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="product-card-body">
          <h5><?php echo htmlspecialchars($row['name']); ?></h5>
          <p><?php echo htmlspecialchars($row['description']); ?></p>
          <a href="<?php echo htmlspecialchars($row['link']); ?>" class="btn-buy" target="_blank">Buy Now</a>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const sidebar = document.querySelector(".sidebar");
  const toggleBtn = document.querySelector("#sidebarToggleTop");

  if (sidebar && toggleBtn) {
    toggleBtn.addEventListener("click", function () {
      sidebar.classList.toggle("active");
    });
  }
});
</script>
</body>
</html>
