<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../../../../config/connection.php';
include_once __DIR__ . '/dashboardV1.php';

$eventsQuery = "SELECT * FROM events ORDER BY event_date ASC";
$eventsResult = $conn->query($eventsQuery);

$animalsQuery = "
  SELECT a.animalId, a.image, a.animalName, a.species, a.description
  FROM featured_animals f
  LEFT JOIN animal a ON f.animalId = a.animalId
";

$animalsResult = $conn->query($animalsQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Events & Featured Animals</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f4f9f9;
      color: #333;
      font-family: 'Poppins', sans-serif;
    }

    /*.top-buttons {*/
    /*  text-align: center;*/
    /*  margin: 30px 0;*/
    /*}*/

    /*.filter-btn {*/
    /*  background-color: #105f6e;*/
    /*  color: white;*/
    /*  border: none;*/
    /*  border-radius: 10px;*/
    /*  padding: 10px 25px;*/
    /*  margin: 0 10px;*/
    /*  transition: background-color 0.2s;*/
    /*}*/

    /*.filter-btn:hover,*/
    /*.filter-btn.active {*/
    /*  background-color: #0c4f5c;*/
    /*}*/

/* ==== Modern tab button style ==== */
.top-buttons {
  text-align: center;
  margin: 30px 0;
}

.filter-btn {
   background-color: #F5C9B0;
  color: white;
  border: none;
  border-radius: 50px;
  padding: 10px 25px;
  margin: 0 8px;
  font-weight: 600;
  transition: all 0.3s ease;
  box-shadow: 0 3px 8px rgba(0, 0, 0, 0.15);
}

.filter-btn:hover {
  background-color: #F5C9B0;
  transform: translateY(-2px);
}

/* === ACTIVE button === */
.filter-btn.active {
background-color: #E07A5F;
  color: #FFFFFF;
  box-shadow: 0 4px 12px rgba(18, 73, 3, 0.4);
  transform: scale(1.05);
}

    .section-title {
      color: #105f6e;
      font-weight: 700;
      text-align: center;
      margin: 30px 0 20px;
      position: relative;
    }

    .section-title::after {
      content: '';
      width: 80px;
      height: 3px;
      background: #105f6e;
      display: block;
      margin: 10px auto;
      border-radius: 10px;
    }

    .card {
      border: none;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
      transition: transform 0.2s, box-shadow 0.2s;
      border-radius: 15px;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }

    .card img {
      border-radius: 15px 15px 0 0;
      height: 300px;
      object-fit: cover;
      width: 100%;
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
      background-color: rgba(0,0,0,0.5);
      border-radius: 50%;
      padding: 12px;
    }

    .card-title {
      color: #105f6e;
      font-weight: 600;
    }

    .btn-view {
      background-color: #105f6e;
      color: white;
      border-radius: 10px;
      border: none;
    }

    .btn-view:hover {
      background-color: #0c4f5c;
    }
    
    .carousel-item {
  transition: opacity 1s ease-in-out, transform 1s ease-in-out;
}

.carousel-item img {
  border-radius: 15px;
}

.carousel-item.active {
  opacity: 1;
  transform: scale(1);
}

.carousel-item-next,
.carousel-item-prev {
  opacity: 0;
  transform: scale(0.98);
}

.btn-view {
  background-color: #105f6e;
  color: #fff;
  border: none;
  border-radius: 8px;
  padding: 8px 20px;
  transition: all 0.3s ease;
}

.btn-view:hover {
  background-color: #0c4f5c;
  transform: translateY(-2px);
}
/* === Adjust content alignment beside sidebar === */
.container.py-4 {
  margin-left: 220px; /* smaller than before for tighter alignment */
  max-width: calc(100% - 240px);
  transition: margin-left 0.3s ease;
}

/* Make sure it’s still responsive */
@media (max-width: 992px) {
  .container.py-4 {
    margin-left: 0;
    max-width: 100%;
  }
}


  </style>
</head>
<body>

 <div class="container py-4">
  <div class="top-buttons">
    <button class="filter-btn active" onclick="showSection('animals')">Featured Animals</button>
    <button class="filter-btn" onclick="showSection('events')">Events</button>
  </div>

  <div id="animals-section">
    <h2 class="section-title">Featured Animals</h2>

    <?php if ($animalsResult && $animalsResult->num_rows > 0): ?>
      <div id="animalCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-inner">
          <?php
          $active = true;
          while ($animal = $animalsResult->fetch_assoc()):
            $animalId = $animal['animalId']; 
            $imagePath = htmlspecialchars($animal['image'] ?? 'assets/img/uploads/animals/default.jpg');
            $animalName = htmlspecialchars($animal['animalName'] ?? 'Unnamed Animal');
            $species = htmlspecialchars($animal['species'] ?? 'Unknown Species');
            $desc = htmlspecialchars($animal['description'] ?? '');
            $activeClass = $active ? 'active' : '';
            $active = false;
          ?>
          <div class="carousel-item <?php echo $activeClass; ?>">
            <div class="row d-flex align-items-center justify-content-center p-4" 
                 style="background: #ffffff; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); max-width: 950px; margin: 0 auto;">
              
              <div class="col-md-6 text-center">
                <img src="/<?php echo $imagePath; ?>" 
                     alt="<?php echo $animalName; ?>"
                     class="img-fluid rounded-4 shadow-sm"
                     style="max-height: 350px; object-fit: cover; width: 100%;"
                     onerror="this.src='/assets/img/uploads/animals/default.jpg';">
              </div>
              <div class="col-md-6 mt-4 mt-md-0 text-center text-md-start px-4">
                <h3 class="fw-bold" style="color: #105f6e;"><?php echo $animalName; ?></h3>
                <p class="text-muted mb-1 fst-italic"><?php echo $species; ?></p>
                <p class="mt-3" style="color: #444; line-height: 1.6;"><?php echo $desc; ?></p>
                <button 
                    class="btn btn-adopt mt-2 viewDetailsBtn" 
                    data-id="<?php echo $animalId; ?>"
                >
                    View Me
                </button>



              </div>

            </div>
          </div>
          <?php endwhile; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#animalCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#animalCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>
    <?php else: ?>
      <p class="text-center text-muted">No featured animals yet.</p>
    <?php endif; ?>
  </div>

 <div id="events-section" style="display:none;">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="section-title m-0">Upcoming Events</h2>
    <h2 class="section-title m-0">Ended Events</h2>
  </div>

  <?php
  $upcomingEvents = [];
  $endedEvents = [];
  $currentDate = date("Y-m-d");

  if ($eventsResult && $eventsResult->num_rows > 0) {
      while ($event = $eventsResult->fetch_assoc()) {
          $eventDate = $event['event_date'] ?? null;
          if ($eventDate && $eventDate >= $currentDate) {
              $upcomingEvents[] = $event;
          } else {
              $endedEvents[] = $event;
          }
      }
  }
  ?>

  <div class="row">
    <!-- UPCOMING EVENTS -->
    <div class="col-md-6">
      <?php if (!empty($upcomingEvents)): ?>
        <?php foreach ($upcomingEvents as $event): 
          $eventTitle = htmlspecialchars($event['title'] ?? 'Untitled Event');
          $eventDate  = date("F d, Y", strtotime($event['event_date']));
          $eventDesc  = htmlspecialchars($event['description'] ?? '');
        ?>
        <div class="card mb-4 p-3 shadow-sm">
          <?php
          // Get all event images
          $eventId = $event['eventId'];
          $imagesQuery = "SELECT image_path FROM event_images WHERE event_id = $eventId";
          $imagesResult = $conn->query($imagesQuery);

          if ($imagesResult && $imagesResult->num_rows > 0):
          ?>
            <!-- Multiple Images Carousel -->
            <div id="eventCarousel<?php echo $eventId; ?>" class="carousel slide" data-bs-ride="carousel">
              <div class="carousel-inner">
                <?php
                $isActive = true;
                while ($img = $imagesResult->fetch_assoc()):
                ?>
                  <div class="carousel-item <?php echo $isActive ? 'active' : ''; ?>">
                    <img src="/assets/img/uploads/events/<?php echo htmlspecialchars($img['image_path']); ?>" 
                         class="d-block w-100 rounded-3"
                         style="height:300px; object-fit:contain; cursor:pointer;"
                         onclick="openImageModal(this.src)">
                  </div>
                <?php
                  $isActive = false;
                endwhile;
                ?>
              </div>
              <button class="carousel-control-prev" type="button" data-bs-target="#eventCarousel<?php echo $eventId; ?>" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#eventCarousel<?php echo $eventId; ?>" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
              </button>
            </div>
          <?php else: ?>
            <!-- Single image fallback -->
            <img src="/assets/img/uploads/events/<?php echo htmlspecialchars($event['image'] ?? 'default.jpg'); ?>" 
                 class="card-img-top rounded-3"
                 style="height:300px; object-fit:contain; cursor:pointer;"
                 onclick="openImageModal(this.src)">
          <?php endif; ?>

          <div class="card-body">
            <h5 class="card-title"><?php echo $eventTitle; ?></h5>
            <p class="text-muted"><i class="bi bi-calendar-event"></i> <?php echo $eventDate; ?></p>
            <p><?php echo $eventDesc; ?></p>
            <button class="btn btn-view">Read More</button>
          </div>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-center text-muted">No upcoming events.</p>
      <?php endif; ?>
    </div>

    <!-- ENDED EVENTS -->
    <div class="col-md-6">
      <?php if (!empty($endedEvents)): ?>
        <?php foreach ($endedEvents as $event): 
          $eventTitle = htmlspecialchars($event['title'] ?? 'Untitled Event');
          $eventDate  = date("F d, Y", strtotime($event['event_date']));
          $eventDesc  = htmlspecialchars($event['description'] ?? '');
        ?>
        <div class="card mb-4 p-3 shadow-sm bg-light">
          <?php
          $eventId = $event['eventId'];
          $imagesQuery = "SELECT image_path FROM event_images WHERE event_id = $eventId";
          $imagesResult = $conn->query($imagesQuery);

          if ($imagesResult && $imagesResult->num_rows > 0):
          ?>
            <div id="endedCarousel<?php echo $eventId; ?>" class="carousel slide" data-bs-ride="carousel">
              <div class="carousel-inner">
                <?php
                $isActive = true;
                while ($img = $imagesResult->fetch_assoc()):
                ?>
                  <div class="carousel-item <?php echo $isActive ? 'active' : ''; ?>">
                    <img src="/assets/img/uploads/events/<?php echo htmlspecialchars($img['image_path']); ?>" 
                         class="d-block w-100 rounded-3"
                         style="height:300px; object-fit:contain; cursor:pointer;"
                         onclick="openImageModal(this.src)">
                  </div>
                <?php
                  $isActive = false;
                endwhile;
                ?>
              </div>
              <button class="carousel-control-prev" type="button" data-bs-target="#endedCarousel<?php echo $eventId; ?>" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#endedCarousel<?php echo $eventId; ?>" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
              </button>
            </div>
          <?php else: ?>
            <img src="/assets/img/uploads/events/<?php echo htmlspecialchars($event['image'] ?? 'default.jpg'); ?>" 
                 class="card-img-top rounded-3"
                 style="height:300px; object-fit:contain; cursor:pointer;"
                 onclick="openImageModal(this.src)">
          <?php endif; ?>

          <div class="card-body">
            <h5 class="card-title"><?php echo $eventTitle; ?></h5>
            <p class="text-muted"><i class="bi bi-calendar-event"></i> <?php echo $eventDate; ?></p>
            <p><?php echo $eventDesc; ?></p>
            <button class="btn btn-secondary" disabled>Event Ended</button>
          </div>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-center text-muted">No ended events.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Modal Viewer for Full Image -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-transparent border-0">
      <img id="modalImage" src="" class="img-fluid rounded shadow">
    </div>
  </div>
</div>


<!-- Animal Details Modal -->
<div class="modal fade" id="animalModal" tabindex="-1" aria-labelledby="animalModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #4386a3;">
        <h5 class="modal-title fw-bold text-white" id="animalModalLabel">Help them find a new home!</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="container-fluid">
          <div class="row">
            <!-- Image -->
            <div class="col-md-4 text-center">
              <img src="" id="animalImage" class="img-fluid rounded mb-3" alt="Animal Image" style="max-height: 300px; width: 100%; object-fit: contain;">
            </div>
            <!-- Details -->
            <div class="col-md-4">
              <h5>Animal Details</h5>
              <p><strong>Name:</strong> <span id="animalName"></span></p>
              <p><strong>Species:</strong> <span id="animalSpecies"></span></p>
              <p><strong>Gender:</strong> <span id="animalGender"></span></p>
              <p><strong>Status:</strong> <span id="animalStatus"></span></p>
              <p><strong>Age:</strong> <span id="animalAge"></span></p>
              <p><strong>Birthday:</strong> <span id="animalBirthday"></span></p>
              <p><strong>Intake Type:</strong> <span id="animalIntakeType"></span></p>
              <p><strong>Intake Date:</strong> <span id="animalIntakeDate"></span></p>
              <p><strong>Description:</strong> <span id="animalDescription"></span></p>
            </div>
            <!-- Medical -->
            <div class="col-md-4">
              <h5>Medical Info</h5>
              <p><strong>Condition:</strong> <span id="animalCondition"></span></p>
              <p><strong>Anti Rabies:</strong> <span id="animalAntiRabies"></span></p>
              <p><strong>5-in-1 Vaccine:</strong> <span id="animalVaccine"></span></p>
              <p><strong>Neutered:</strong> <span id="animalNeutered"></span></p>
              <p><strong>Deticked:</strong> <span id="animalDeticked"></span></p>
              <p><strong>Dewormed:</strong> <span id="animalDewormed"></span></p>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <a href="#" id="adoptButton" class="btn btn-primary fw-bold">Adopt Now</a>
      </div>
    </div>
  </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function openImageModal(src) {
  document.getElementById('modalImage').src = src;
  new bootstrap.Modal(document.getElementById('imageModal')).show();
}
</script>

<script>
function showAnimalDetails(animalId) {
    $.ajax({
        url: '../../../models/getAnimalDetails.php', 
        type: 'GET',
        data: { animalId: animalId },
        dataType: 'json',
        success: function(response) {
            $('#animalImage').attr('src', '/' + response.image);
            $('#animalName').text(response.animalName);
            $('#animalSpecies').text(response.species);
            $('#animalGender').text(response.gender);
            $('#animalStatus').text(response.status);
            $('#animalAge').text(response.age);
            $('#animalBirthday').text(response.birthday);
            $('#animalIntakeType').text(response.intakeType);
            $('#animalIntakeDate').text(response.intakeDate);
            $('#animalDescription').text(response.description);

            $('#animalCondition').text(response.condition); 
            $('#animalAntiRabies').text(response.antiRabies);
            $('#animalVaccine').text(response.vaccine);
            $('#animalNeutered').text(response.neutered);
            $('#animalDeticked').text(response.deticked);
            $('#animalDewormed').text(response.dewormed);

            $('#adoptButton').attr('href', '../Adoption/adopt.php?animalId=' + animalId);

            $('#animalModal').modal('show');
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            alert('Failed to fetch animal details.');
        }
    });
}

$(document).on('click', '.viewDetailsBtn', function() {
    var animalId = $(this).data('id');
    showAnimalDetails(animalId);
});

$(document).on('click', '#adoptButton', function(event) {
    event.preventDefault();
    var href = $(this).attr('href');

    Swal.fire({
        title: 'Are you sure you want to adopt?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'No',
        customClass: {
            confirmButton: 'btn btn-confirm',
            cancelButton: 'btn btn-cancel'
        },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = href;
        }
    });
});
</script>


  <script>
    function showSection(section) {
      document.getElementById('events-section').style.display = section === 'events' ? 'block' : 'none';
      document.getElementById('animals-section').style.display = section === 'animals' ? 'block' : 'none';

      document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
      document.querySelector(`.filter-btn[onclick="showSection('${section}')"]`).classList.add('active');
    }
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.js"></script>
</body>
</html>
