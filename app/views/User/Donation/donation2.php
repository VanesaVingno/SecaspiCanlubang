<?php    
include '../../../../config/connection.php'; 
include '../Homepage/dashboardV1.php';

$qrs = mysqli_query($conn, "SELECT * FROM donation_qr WHERE status=1");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Donation</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
      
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
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      z-index: 1000; 
        
    }
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f9fafc;
      color: #333;
      margin: 0;
      padding: 0;
      
    }
    .hero {
      text-align: center;
      margin-top: 0;
    }
    .hero h1 {
      font-size: 2.2rem;
      font-weight: 700;
      color: #2c3e50;
    }
    .hero p {
      font-size: 1rem;
      color: #2a2a2bff;
      margin-top: 8px;
    }
    .donation-section {
      text-align: center;
      padding: 40px 20px;
      min-height: calc(100vh - 200px);
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .donation-card {
      background: #fff;
      border: 1px solid #eaeaea;
      border-radius: 12px;
      padding: 25px;
      transition: 0.3s ease;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }
    .donation-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
    }
    .donation-card img {
      max-width: 340px; 
      width: 100%;
      margin-bottom: 15px;
    }
    .donation-card p {
      font-weight: 600;
      font-size: 1rem;
      color: #2c3e50;
      margin: 0;
    }
    .donation section {
    padding: 60px 20px;
}
  </style>
</head>
<body>
<section class="hero">
  <h1>Give Hope. Save Paws</h1>
  <p>Choose your preferred method below and scan the QR code to send your donations.</p>
</section>

<section id="donation" class="donation-section">
  <div class="row justify-content-center g-4">
<?php while($row = mysqli_fetch_assoc($qrs)) : ?>
  <div class="col-md-4 col-sm-6 d-flex">
    <div class="donation-card w-100">
      <img src="/assets/img/donation/<?php echo htmlspecialchars($row['image']); ?>" alt="QR Image">
      <p><?php echo $row['method']; ?></p>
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
