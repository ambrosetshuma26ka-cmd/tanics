<?php
include('includes/header.php');
include('includes/db_connection.php');

// Fetch all parent services from the parent_services table
$query = "SELECT * FROM parent_services ORDER BY created_at DESC";
$result = $conn->query($query);
$parent_services = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Our Services</title>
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
    .btn-primary {
      background-color: #0d6efd;
      border: none;
      border-radius: 50px;
      padding: 0.5rem 1.5rem;
      transition: background-color 0.3s ease;
    }
    .btn-primary:hover {
      background-color: #0b5ed7;
    }
  </style>
</head>
<body>
  <!-- Wrapper for Sticky Footer -->
  <div class="d-flex flex-column min-vh-100">
    <div class="container my-5 flex-grow-1">
      <h1 class="text-center mb-5">Our Services</h1>
      <div class="row g-4 justify-content-center">
        <?php foreach ($parent_services as $parent): ?>
          <div class="col-md-4 col-sm-6">
            <div class="card h-100">
              <img src="admin/uploads/<?= htmlspecialchars($parent['image']) ?>" alt="<?= htmlspecialchars($parent['parent_service_name']) ?>" class="card-img-top service-image">
              <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($parent['parent_service_name']) ?></h5>
                <a href="services_2.php?parent_id=<?= urlencode($parent['id']) ?>" class="btn btn-primary mt-auto">View Services</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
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
