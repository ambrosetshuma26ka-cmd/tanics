<?php
include 'includes/admin_check.php';
include 'includes/db_connection.php';
include 'includes/header.php';

// Check if an ID is provided; if not, redirect back
if (!isset($_GET['id'])) {
    echo "<script>alert('No service ID provided.'); window.location.href='manage_services.php';</script>";
    exit();
}

$id = intval($_GET['id']);

// Retrieve the service record
$query = "SELECT * FROM services WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('Service not found.'); window.location.href='manage_services.php';</script>";
    exit();
}

$service = $result->fetch_assoc();

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $parent_service_name = $_POST['parent_service_name'];
    $service_name = $_POST['service_name'];
    $description = $_POST['description'];
    
    // Optionally, you can handle image updates here (if needed).
    // For now, we update only the text fields.
    $update_query = "UPDATE services SET parent_service_name = ?, service_name = ?, description = ? WHERE id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param('sssi', $parent_service_name, $service_name, $description, $id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Service updated successfully!'); window.location.href='manage_services.php';</script>";
        exit();
    } else {
        $error = "Error updating service: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Service - Tanics Engineering</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      color: #333;
      font-family: 'Roboto', sans-serif;
    }
    .container {
      background: #fff;
      padding: 20px;
      margin-top: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>
  <div class="container my-5">
    <h1 class="mb-4 text-center">Edit Service</h1>
    <?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
          <label for="parent_service_name" class="form-label">Parent Service Name</label>
          <input type="text" name="parent_service_name" id="parent_service_name" class="form-control" value="<?= htmlspecialchars($service['parent_service_name']) ?>" required>
      </div>
      <div class="mb-3">
          <label for="service_name" class="form-label">Service Name</label>
          <input type="text" name="service_name" id="service_name" class="form-control" value="<?= htmlspecialchars($service['service_name']) ?>" required>
      </div>
      <div class="mb-3">
          <label for="description" class="form-label">Description</label>
          <textarea name="description" id="description" class="form-control" rows="5" required><?= htmlspecialchars($service['description']) ?></textarea>
      </div>
      <!-- Optionally display the current image -->
      <?php if (!empty($service['image'])): ?>
      <div class="mb-3">
          <label class="form-label">Current Image:</label>
          <div>
              <img src="uploads/<?= htmlspecialchars($service['image']) ?>" alt="Service Image" width="100">
          </div>
      </div>
      <?php endif; ?>
      
      <div class="mb-3">
          <label for="image" class="form-label">Update Main Image</label>
          <input type="file" name="image" id="image" class="form-control" accept="image/*">
      </div>
     
      <button type="submit" class="btn btn-success">Update Service</button>
      <a href="manage_services.php" class="btn btn-secondary">Cancel</a>
    </form>
  </div>
  
  <?php include 'includes/footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
