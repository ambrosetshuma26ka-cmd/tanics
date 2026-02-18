<?php
include 'includes/admin_check.php';
include 'includes/db_connection.php';
include 'includes/header.php'; // Header import

// --------------------
// DATABASE QUERIES
// --------------------

// Appointments Statistics (including canceled from admin_schedule)
$appointments_query = "SELECT COUNT(*) as total, 
                               SUM(status = 'Completed') as completed, 
                               SUM(status = 'Cancelled') as cancelled
                        FROM appointments";
$appointments_result = mysqli_query($conn, $appointments_query);
$appointments_data = mysqli_fetch_assoc($appointments_result);

// Canceled appointments from admin_schedule
$canceled_query = "SELECT COUNT(*) as canceled FROM admin_schedule";
$canceled_result = mysqli_query($conn, $canceled_query);
$canceled_data = mysqli_fetch_assoc($canceled_result);

// Upcoming appointments (next 7 days)
$upcoming_appointments_query = "SELECT * FROM appointments 
                                WHERE appointment_date >= CURDATE() 
                                AND appointment_date <= CURDATE() + INTERVAL 7 DAY
                                ORDER BY appointment_date ASC";
$upcoming_appointments_result = mysqli_query($conn, $upcoming_appointments_query);

// Blogs statistics
$blogs_query = "SELECT COUNT(*) as total FROM blogs";
$blogs_result = mysqli_query($conn, $blogs_query);
$blogs_data = mysqli_fetch_assoc($blogs_result);

// Clients statistics
$clients_query = "SELECT COUNT(*) as total FROM clients";
$clients_result = mysqli_query($conn, $clients_query);
$clients_data = mysqli_fetch_assoc($clients_result);

// Projects statistics
$projects_query = "SELECT COUNT(*) as total FROM projects";
$projects_result = mysqli_query($conn, $projects_query);
$projects_data = mysqli_fetch_assoc($projects_result);

// Reviews statistics
$reviews_query = "SELECT COUNT(*) as total, AVG(rating) as average_rating FROM reviews";
$reviews_result = mysqli_query($conn, $reviews_query);
$reviews_data = mysqli_fetch_assoc($reviews_result);

// Subscribers statistics
$subscribers_query = "SELECT COUNT(*) as total FROM subscribers";
$subscribers_result = mysqli_query($conn, $subscribers_query);
$subscribers_data = mysqli_fetch_assoc($subscribers_result);

// --------------------
// COOKIE ANALYTICS & PERFORMANCE TRACKING
// --------------------

// Use proper domain for all cookies: .tanics.co.za
$cookie_options = [
    'expires' => time() + (86400 * 30),
    'path' => '/',
    'domain' => '.tanics.co.za',
    'secure' => false,    // Set to true if using HTTPS
    'httponly' => false,
    'samesite' => 'Lax'
];

// Visitor cookie (for tracking unique visitors)
if (!isset($_COOKIE['site_visitor'])) {
    setcookie('site_visitor', time(), $cookie_options);
}

// Track session start time (if not set)
if (!isset($_COOKIE['session_start_time'])) {
    setcookie('session_start_time', time(), $cookie_options);
    $session_duration = 0;
} else {
    $session_duration = time() - $_COOKIE['session_start_time'];
}

// Track page load time using microtime
$start_time = microtime(true);
if (!isset($_COOKIE['page_load_time'])) {
    $load_time = microtime(true) - $start_time; // This will be near zero on first load
    setcookie('page_load_time', $load_time, $cookie_options);
} else {
    $load_time = $_COOKIE['page_load_time'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard - Tanics Engineering</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/styles2.css">
  <style>
    body {
      background-color: #f4f6f9;
      color: #333;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .header-title {
      text-align: center;
      margin: 40px 0 20px;
      color: #2c3e50;
      font-weight: bold;
    }
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      margin-bottom: 20px;
      overflow: hidden;
    }
    .card-header {
      background-color: #3498db;
      color: #fff;
      font-weight: bold;
      padding: 15px;
    }
    .card-body {
      background-color: #fff;
      padding: 20px;
    }
    .card-footer {
      background-color: #f7f7f7;
      text-align: center;
      padding: 10px;
    }
    .btn-custom {
      background-color: #3498db;
      border: none;
      color: #fff;
      padding: 10px 20px;
      font-size: 16px;
      border-radius: 8px;
    }
    .btn-custom:hover {
      background-color: #2980b9;
    }
    .analytics-section {
      margin-top: 40px;
    }
    .section-title {
      margin-bottom: 20px;
      text-align: center;
      font-size: 1.5rem;
      color: #2c3e50;
    }
    /* Cookie Analytics Table */
    .cookie-table th,
    .cookie-table td {
      vertical-align: middle;
      text-align: center;
    }
  </style>
</head>
<body>

<div class="container mt-4">
  <h2 class="header-title">Admin Dashboard</h2>

  <div class="row">
    <!-- Appointments Stats -->
    <div class="col-md-4">
      <div class="card">
        <div class="card-header">Appointments</div>
        <div class="card-body">
          <p>Total Appointments: <strong><?php echo $appointments_data['total']; ?></strong></p>
          <p>Completed: <strong><?php echo $appointments_data['completed']; ?></strong></p>
          <p>Cancelled (Admin Schedule): <strong><?php echo $canceled_data['canceled']; ?></strong></p>
        </div>
      </div>
    </div>
    <!-- Blogs Stats -->
    <div class="col-md-4">
      <div class="card">
        <div class="card-header">Blogs</div>
        <div class="card-body">
          <p>Total Blogs: <strong><?php echo $blogs_data['total']; ?></strong></p>
        </div>
      </div>
    </div>
    <!-- Clients Stats -->
    <div class="col-md-4">
      <div class="card">
        <div class="card-header">Clients</div>
        <div class="card-body">
          <p>Total Clients: <strong><?php echo $clients_data['total']; ?></strong></p>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <!-- Projects Stats -->
    <div class="col-md-4">
      <div class="card">
        <div class="card-header">Projects</div>
        <div class="card-body">
          <p>Total Projects: <strong><?php echo $projects_data['total']; ?></strong></p>
        </div>
      </div>
    </div>
    <!-- Reviews Stats -->
    <div class="col-md-4">
      <div class="card">
        <div class="card-header">Reviews</div>
        <div class="card-body">
          <p>Total Reviews: <strong><?php echo $reviews_data['total']; ?></strong></p>
          <p>Average Rating: <strong><?php echo round($reviews_data['average_rating'], 2); ?></strong> / 5</p>
        </div>
      </div>
    </div>
    <!-- Subscribers Stats -->
    <div class="col-md-4">
      <div class="card">
        <div class="card-header">Subscribers</div>
        <div class="card-body">
          <p>Total Subscribers: <strong><?php echo $subscribers_data['total']; ?></strong></p>
        </div>
      </div>
    </div>
  </div>

  <!-- Upcoming Appointments Table -->
  <div class="row analytics-section">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">Upcoming Appointments</div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>User Name</th>
                  <th>Email</th>
                  <th>Meeting Type</th>
                  <th>Appointment Date</th>
                  <th>Appointment Time</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($appointment = mysqli_fetch_assoc($upcoming_appointments_result)) { ?>
                  <tr>
                    <td><?php echo htmlspecialchars($appointment['user_name']); ?></td>
                    <td><?php echo htmlspecialchars($appointment['email']); ?></td>
                    <td><?php echo htmlspecialchars($appointment['meeting_type']); ?></td>
                    <td><?php echo htmlspecialchars($appointment['appointment_date']); ?></td>
                    <td><?php echo htmlspecialchars($appointment['appointment_time']); ?></td>
                    <td><?php echo htmlspecialchars($appointment['status']); ?></td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Analytics Charts -->
  <div class="row analytics-section">
    <!-- Site Traffic Analytics Chart -->
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">Site Traffic Analytics</div>
        <div class="card-body">
          <canvas id="trafficChart"></canvas>
        </div>
      </div>
    </div>
  </div>

  <div class="row analytics-section">
    <!-- Page Load Time Chart -->
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">Page Load Time (Seconds)</div>
        <div class="card-body">
          <canvas id="pageLoadTimeChart"></canvas>
        </div>
      </div>
    </div>
    <!-- Session Duration Chart -->
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">Session Duration (Seconds)</div>
        <div class="card-body">
          <canvas id="sessionDurationChart"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- Additional Analytics: Page Visits -->
  <div class="row analytics-section">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">Page Visits Analytics</div>
        <div class="card-body">
          <canvas id="pageVisitsChart"></canvas>
        </div>
        <div class="card-footer">
          <small>Pages: index.php, about.php, services.php, services2.php, contact.php</small>
        </div>
      </div>
    </div>
  </div>

  <!-- Cookie Analytics Table -->
  <div class="row analytics-section">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">Cookie Analytics</div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table cookie-table">
              <thead>
                <tr>
                  <th>Cookie Name</th>
                  <th>Value</th>
                </tr>
              </thead>
              <tbody>
                <?php
                  foreach ($_COOKIE as $name => $value) {
                      echo "<tr><td>" . htmlspecialchars($name) . "</td><td>" . htmlspecialchars($value) . "</td></tr>";
                  }
                ?>
              </tbody>
            </table>
          </div>
          <p class="text-muted text-center"><small>All cookies are set for the domain <strong>.tanics.co.za</strong></small></p>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Chart.js Scripts -->
  <script>
    // Site Traffic Analytics Chart (Sample Data)
    const trafficData = {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
      datasets: [{
        label: 'Site Visitors',
        data: [120, 150, 170, 200, 180, 220],
        borderColor: '#3498db',
        backgroundColor: 'rgba(52, 152, 219, 0.2)',
        borderWidth: 2,
        tension: 0.3
      }]
    };
    const trafficCtx = document.getElementById('trafficChart').getContext('2d');
    new Chart(trafficCtx, {
      type: 'line',
      data: trafficData,
      options: {
        responsive: true,
        scales: {
          x: { beginAtZero: true },
          y: { beginAtZero: true }
        }
      }
    });

    // Page Load Time Chart
    const pageLoadData = {
      labels: ['Page Load Time'],
      datasets: [{
        label: 'Load Time (Seconds)',
        data: [<?php echo $load_time; ?>],
        borderColor: '#e74c3c',
        backgroundColor: 'rgba(231, 76, 60, 0.2)',
        borderWidth: 2
      }]
    };
    const pageLoadCtx = document.getElementById('pageLoadTimeChart').getContext('2d');
    new Chart(pageLoadCtx, {
      type: 'bar',
      data: pageLoadData,
      options: {
        responsive: true,
        scales: {
          y: { beginAtZero: true }
        }
      }
    });

    // Session Duration Chart
    const sessionDurationData = {
      labels: ['Session Duration'],
      datasets: [{
        label: 'Duration (Seconds)',
        data: [<?php echo $session_duration; ?>],
        borderColor: '#2ecc71',
        backgroundColor: 'rgba(46, 204, 113, 0.2)',
        borderWidth: 2
      }]
    };
    const sessionDurationCtx = document.getElementById('sessionDurationChart').getContext('2d');
    new Chart(sessionDurationCtx, {
      type: 'bar',
      data: sessionDurationData,
      options: {
        responsive: true,
        scales: {
          y: { beginAtZero: true }
        }
      }
    });

    // Page Visits Analytics Chart (Sample Data for key pages)
    const pageVisitsData = {
      labels: ['index.php', 'about.php', 'services.php', 'services2.php', 'contact.php'],
      datasets: [{
        label: 'Visits',
        data: [300, 150, 200, 180, 120],
        backgroundColor: [
          'rgba(52, 152, 219, 0.6)',
          'rgba(46, 204, 113, 0.6)',
          'rgba(231, 76, 60, 0.6)',
          'rgba(155, 89, 182, 0.6)',
          'rgba(241, 196, 15, 0.6)'
        ],
        borderColor: [
          '#3498db',
          '#2ecc71',
          '#e74c3c',
          '#9b59b6',
          '#f1c40f'
        ],
        borderWidth: 1
      }]
    };
    const pageVisitsCtx = document.getElementById('pageVisitsChart').getContext('2d');
    new Chart(pageVisitsCtx, {
      type: 'bar',
      data: pageVisitsData,
      options: {
        responsive: true,
        scales: {
          y: { beginAtZero: true }
        }
      }
    });
  </script>
</div>

<?php include 'includes/footer.php'; ?>
<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
