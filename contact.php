<?php
// contact.php

// Include the mail configuration and header files
include 'mail-config.php';
include 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <script src="https://kit.fontawesome.com/your-kit-id.js" crossorigin="anonymous"></script>
  <!-- SweetAlert2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
  <style>
    body {
      background: #f0f2f5;
      font-family: 'Segoe UI', sans-serif;
    }
    h1, h2 {
      font-weight: 600;
      color: #333;
    }
    /* Quick-info blocks */
    .quick-info {
      display: flex;
      gap: 1.5rem;
      margin-bottom: 1.5rem;
      flex-wrap: wrap;
    }
    .quick-info .info-item {
      flex: 1 1 140px;
      background: #fff;
      border-radius: 1rem;
      padding: .75rem 1rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      text-align: center;
    }
    .quick-info .info-item i {
      font-size: 1.25rem;
      color: #0d6efd;
      margin-bottom: .25rem;
    }
    .quick-info .info-item p {
      margin: 0;
      font-size: .9rem;
      color: #555;
    }
    /* Form field styling */
    .form-control {
      border-radius: 2rem;
      background: #fff;
      border: 1px solid #ccc;
      padding: .75rem 1.25rem;
      transition: all .3s ease;
    }
    .form-control:focus {
      border-color: #0d6efd;
      box-shadow: 0 0 0 0.2rem rgba(13,110,253,0.25);
      background: #fafbfc;
    }
    /* Send button styling */
    .btn-send {
      border-radius: 2rem;
      padding: .65rem 2rem;
      background: linear-gradient(135deg, #0d6efd, #6610f2);
      border: none;
      font-weight: 500;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: transform .2s ease;
    }
    .btn-send i {
      margin-right: .5rem;
    }
    .btn-send:hover {
      transform: translateY(-2px);
      background: linear-gradient(135deg, #6610f2, #0d6efd);
    }
    /* Map & Address */
    #map {
      height: 400px;
      width: 100%;
      margin-bottom: 1rem;
      border-radius: 1rem;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .office-hours {
      background: #fff;
      border-radius: 1rem;
      padding: 1rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      font-size: .9rem;
      color: #555;
      margin-top: 1rem;
    }
  </style>
</head>
<body>
  <div class="container py-4">
    <h1 class="text-center mb-4">Contact Us</h1>

    <!-- Quick-info -->
    <div class="quick-info">
      <div class="info-item">
        <i class="fas fa-phone-alt"></i>
        <p>+27 12 656 0083<br>+27 65 886 9561</p>
      </div>
      <div class="info-item">
        <i class="fas fa-envelope"></i>
        <p>info@tanics.co.za</p>
      </div>
      <div class="info-item">
        <i class="fas fa-clock"></i>
        <p>Mon–Fri: 8am–5pm<br>Sat: 9am–1pm</p>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6">
        <h2>Get in Touch</h2>
        <form action="process-contact.php" method="post">
          <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
          </div>
          <button type="submit" class="btn btn-send text-white">
            <i class="fas fa-paper-plane"></i> Send Message
          </button>
        </form>
      </div>

      <div class="col-md-6">
        <h2>Our Location</h2>
        <div id="map"></div>
        <p><strong>Address:</strong> Celtis Gardens, 310 Basson Rd, Celtisdal, Centurion, 0157</p>
        <div class="office-hours">
          <strong>Office Hours:</strong><br>
          Monday – Friday: 08:00 – 17:00<br>
          Saturday: 09:00 – 13:00<br>
          Sunday & Public Holidays: Closed
        </div>
      </div>
    </div>
  </div>

  <!-- Leaflet JS and CSS -->
  <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    // Initialize the map (Celtis Gardens)
    var map = L.map('map').setView([-25.863563412469315, 28.13391096535155], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
    }).addTo(map);
    L.marker([-25.863563412469315, 28.13391096535155]).addTo(map)
      .bindPopup('Celtis Gardens, 310 Basson Rd, Celtisdal, Centurion, 0157')
      .openPopup();

    // SweetAlert2 on success
    document.addEventListener("DOMContentLoaded", function() {
      const urlParams = new URLSearchParams(window.location.search);
      if (urlParams.get('success') === '1') {
        Swal.fire({
          title: 'Sending Message...',
          html: 'Please wait...',
          allowOutsideClick: false,
          didOpen: () => { Swal.showLoading(); }
        });
        setTimeout(() => {
          Swal.fire({
            title: 'Message sent successfully!',
            icon: 'success',
            showConfirmButton: true,
            timer: 1500
          });
        }, 1500);
      }
    });
  </script>

  <?php include 'includes/footer.php'; ?>
</body>
</html>
