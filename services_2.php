<?php
include('includes/header.php');
include('includes/db_connection.php');

// Get parent_id from query parameter (using an integer for accuracy)
$parent_id = isset($_GET['parent_id']) ? (int)$_GET['parent_id'] : 0;
if ($parent_id <= 0) {
    header("Location: services.php");
    exit();
}

// Fetch parent service info for display
$parentQuery = "SELECT * FROM parent_services WHERE id = ?";
$stmt = $conn->prepare($parentQuery);
$stmt->bind_param("i", $parent_id);
$stmt->execute();
$parentResult = $stmt->get_result();
$parent = $parentResult->fetch_assoc();
if (!$parent) {
    header("Location: services.php");
    exit();
}

// Fetch all services under this parent service using the foreign key
$query = "SELECT * FROM services WHERE parent_service_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $parent_id);
$stmt->execute();
$result = $stmt->get_result();
$services = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($parent['parent_service_name']) ?> - Services</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
  <style>
    body {
      background: #f0f2f5;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card {
      border: none;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      margin-bottom: 2rem;
      opacity: 0;
      transform: translateY(20px);
      transition: opacity 0.6s ease-out, transform 0.6s ease-out;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
    }
    .card.visible {
      opacity: 1;
      transform: translateY(0);
    }
    .service-image {
      height: 220px;
      object-fit: cover;
      filter: brightness(0.9);
    }
    .card-body {
      padding: 1.5rem;
      text-align: center;
      display: flex;
      flex-direction: column;
    }
    .card-title {
      margin-bottom: 1rem;
      font-size: 1.5rem;
      color: #333;
    }
    .btn-info {
      background-color: #17a2b8;
      border: none;
      border-radius: 50px;
      padding: 0.5rem 1.5rem;
      transition: background-color 0.3s ease;
    }
    .btn-info:hover {
      background-color: #138496;
    }
    /* Modal Styles */
    .modal-header {
      background: #0d6efd;
      color: #fff;
    }
    .modal-header .btn-close {
      filter: invert(1);
    }
    .modal-footer .btn-primary {
      background-color: #0d6efd;
      border: none;
      border-radius: 50px;
      padding: 0.5rem 1.5rem;
      transition: background-color 0.3s ease;
    }
    .modal-footer .btn-primary:hover {
      background-color: #0b5ed7;
    }
    .modal-footer .btn-secondary {
      border-radius: 50px;
      padding: 0.5rem 1.5rem;
    }
  </style>
</head>
<body>
  <!-- Wrapper for Sticky Footer -->
  <div class="d-flex flex-column min-vh-100">
    <div class="container my-5 flex-grow-1">
      <h1 class="text-center mb-4"><?= htmlspecialchars($parent['parent_service_name']) ?> Services</h1>
      <div class="row g-4 justify-content-center">
        <?php if(count($services) > 0): ?>
          <?php foreach ($services as $service): ?>
            <div class="col-md-4 col-sm-6">
              <div class="card h-100">
                <img src="admin/uploads/<?= htmlspecialchars($service['image']) ?>" alt="<?= htmlspecialchars($service['service_name']) ?>" class="card-img-top service-image">
                <div class="card-body">
                  <h5 class="card-title"><?= htmlspecialchars($service['service_name']) ?></h5>
                  <button class="btn btn-info mt-auto" data-bs-toggle="modal" data-bs-target="#serviceModal<?= $service['id'] ?>">Learn More</button>
                </div>
              </div>
            </div>

            <!-- Modal for Service Details -->
            <div class="modal fade" id="serviceModal<?= $service['id'] ?>" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog modal-lg">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title"><?= htmlspecialchars($service['service_name']) ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <div class="row align-items-center">
                      <!-- Description Section -->
                      <div class="col-md-6">
                        <p><?= nl2br(htmlspecialchars($service['description'])) ?></p>
                      </div>
                      <!-- Additional Images Section -->
                      <div class="col-md-6 text-center">
                        <?php if (!empty($service['additional_image1'])): ?>
                          <img src="admin/uploads/<?= htmlspecialchars($service['additional_image1']) ?>" alt="Additional Image 1" class="img-fluid rounded mb-2">
                        <?php endif; ?>
                        <?php if (!empty($service['additional_image2'])): ?>
                          <img src="admin/uploads/<?= htmlspecialchars($service['additional_image2']) ?>" alt="Additional Image 2" class="img-fluid rounded">
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <a href="appointment_page.php" class="btn btn-primary">Book an Appointment</a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="col-12">
            <p class="text-center">No services found under this category.</p>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <?php include('includes/footer.php'); ?>
  </div>
  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Smooth fade-in transitions for cards
    document.addEventListener('DOMContentLoaded', function() {
      const cards = document.querySelectorAll('.card');
      setTimeout(function() {
        cards.forEach(card => {
          card.classList.add('visible');
        });
      }, 200);
    });
  </script>
</body>
</html>
