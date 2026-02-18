<?php
// Start output buffering so headers can be modified even if output occurs
ob_start();

include 'includes/admin_check.php';
include 'includes/db_connection.php';

$target_dir = "uploads/";

// ---------- AJAX Endpoint for Smooth Pagination ----------
if (isset($_GET['ajax'])) {
    $tab = $_GET['ajax'];
    if ($tab == 'parent') {
        $parent_search = isset($_GET['parent_search']) ? $conn->real_escape_string($_GET['parent_search']) : '';
        $parent_page = isset($_GET['parent_page']) ? (int)$_GET['parent_page'] : 1;
        if ($parent_page < 1) { $parent_page = 1; }
        $parent_limit = 5;
        $parent_offset = ($parent_page - 1) * $parent_limit;

        $parentQuery = "SELECT * FROM parent_services";
        if ($parent_search) {
            $parentQuery .= " WHERE parent_service_name LIKE '%$parent_search%'";
        }
        $parentQuery .= " ORDER BY created_at DESC LIMIT $parent_limit OFFSET $parent_offset";

        $parentCountQuery = "SELECT COUNT(*) as total FROM parent_services";
        if ($parent_search) {
            $parentCountQuery .= " WHERE parent_service_name LIKE '%$parent_search%'";
        }
        $parentCountResult = $conn->query($parentCountQuery);
        $parentTotalRows = $parentCountResult->fetch_assoc()['total'];
        $parentTotalPages = ceil($parentTotalRows / $parent_limit);
        $parentServicesResult = $conn->query($parentQuery);
        $parentServices = $parentServicesResult->fetch_all(MYSQLI_ASSOC);

        ob_start();
        ?>
        <table class="table table-bordered mb-3">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Parent Service Name</th>
              <th>Image</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="parentServicesTable">
            <?php if ($parentServices): ?>
              <?php foreach ($parentServices as $parent): ?>
                <tr data-id="<?= $parent['id'] ?>"
                    data-parent_service_name="<?= htmlspecialchars($parent['parent_service_name']) ?>"
                    data-image="<?= $parent['image'] ?>">
                  <td><?= $parent['id'] ?></td>
                  <td><?= htmlspecialchars($parent['parent_service_name']) ?></td>
                  <td>
                    <?php if ($parent['image']): ?>
                      <img src="uploads/<?= $parent['image'] ?>" width="50">
                    <?php else: ?>
                      <span>No Image</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <button type="button" class="btn btn-sm btn-success editParentButton">Edit</button>
                    <form method="POST" class="d-inline deleteParentForm">
                      <input type="hidden" name="action" value="delete_parent">
                      <input type="hidden" name="id" value="<?= $parent['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="4" class="text-center">No parent services found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
        <nav>
          <ul class="pagination">
            <?php if ($parent_page > 1): ?>
              <li class="page-item">
                <a class="page-link parentPaginationLink" href="#" data-page="<?= $parent_page-1 ?>">Previous</a>
              </li>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $parentTotalPages; $i++): ?>
              <li class="page-item <?= ($i == $parent_page) ? 'active' : '' ?>">
                <a class="page-link parentPaginationLink" href="#" data-page="<?= $i ?>"><?= $i ?></a>
              </li>
            <?php endfor; ?>
            <?php if ($parent_page < $parentTotalPages): ?>
              <li class="page-item">
                <a class="page-link parentPaginationLink" href="#" data-page="<?= $parent_page+1 ?>">Next</a>
              </li>
            <?php endif; ?>
          </ul>
        </nav>
        <?php
        $output = ob_get_clean();
        echo $output;
        exit();
    } elseif ($tab == 'service') {
        $service_search = isset($_GET['service_search']) ? $conn->real_escape_string($_GET['service_search']) : '';
        $service_page = isset($_GET['service_page']) ? (int)$_GET['service_page'] : 1;
        if ($service_page < 1) { $service_page = 1; }
        $service_limit = 5;
        $service_offset = ($service_page - 1) * $service_limit;

        $serviceQuery = "SELECT s.*, p.parent_service_name FROM services s LEFT JOIN parent_services p ON s.parent_service_id = p.id";
        if ($service_search) {
            $serviceQuery .= " WHERE (s.service_name LIKE '%$service_search%' OR s.description LIKE '%$service_search%' OR p.parent_service_name LIKE '%$service_search%')";
        }
        $serviceQuery .= " ORDER BY s.created_at DESC LIMIT $service_limit OFFSET $service_offset";

        $serviceCountQuery = "SELECT COUNT(*) as total FROM services s LEFT JOIN parent_services p ON s.parent_service_id = p.id";
        if ($service_search) {
            $serviceCountQuery .= " WHERE (s.service_name LIKE '%$service_search%' OR s.description LIKE '%$service_search%' OR p.parent_service_name LIKE '%$service_search%')";
        }
        $serviceCountResult = $conn->query($serviceCountQuery);
        $serviceTotalRows = $serviceCountResult->fetch_assoc()['total'];
        $serviceTotalPages = ceil($serviceTotalRows / $service_limit);
        $servicesResult = $conn->query($serviceQuery);
        $services = $servicesResult->fetch_all(MYSQLI_ASSOC);

        ob_start();
        ?>
        <table class="table table-bordered mb-3">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Parent Service</th>
              <th>Service Name</th>
              <th>Description</th>
              <th>Main Image</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="servicesTable">
            <?php if ($services): ?>
              <?php foreach ($services as $service): ?>
                <tr data-id="<?= $service['id'] ?>"
                    data-parent_service_id="<?= $service['parent_service_id'] ?>"
                    data-service_name="<?= htmlspecialchars($service['service_name']) ?>"
                    data-description="<?= htmlspecialchars($service['description']) ?>"
                    data-image="<?= $service['image'] ?>"
                    data-additional_image1="<?= $service['additional_image1'] ?>"
                    data-additional_image2="<?= $service['additional_image2'] ?>">
                  <td><?= $service['id'] ?></td>
                  <td><?= htmlspecialchars($service['parent_service_name']) ?></td>
                  <td><?= htmlspecialchars($service['service_name']) ?></td>
                  <td><?= htmlspecialchars($service['description']) ?></td>
                  <td>
                    <?php if ($service['image']): ?>
                      <img src="uploads/<?= $service['image'] ?>" width="50">
                    <?php else: ?>
                      <span>No Image</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <button type="button" class="btn btn-sm btn-success editServiceButton">Edit</button>
                    <form method="POST" class="d-inline deleteServiceForm">
                      <input type="hidden" name="action" value="delete_service">
                      <input type="hidden" name="id" value="<?= $service['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="6" class="text-center">No services found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
        <nav>
          <ul class="pagination">
            <?php if ($service_page > 1): ?>
              <li class="page-item">
                <a class="page-link servicePaginationLink" href="#" data-page="<?= $service_page-1 ?>">Previous</a>
              </li>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $serviceTotalPages; $i++): ?>
              <li class="page-item <?= ($i == $service_page) ? 'active' : '' ?>">
                <a class="page-link servicePaginationLink" href="#" data-page="<?= $i ?>"><?= $i ?></a>
              </li>
            <?php endfor; ?>
            <?php if ($service_page < $serviceTotalPages): ?>
              <li class="page-item">
                <a class="page-link servicePaginationLink" href="#" data-page="<?= $service_page+1 ?>">Next</a>
              </li>
            <?php endif; ?>
          </ul>
        </nav>
        <?php
        $output = ob_get_clean();
        echo $output;
        exit();
    }
}

// ---------- Handle Form Submissions ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    
    // --- Parent Services CRUD ---
    if ($action === 'add_parent') {
        $parent_service_name = $_POST['parent_service_name'];
        $image = (!empty($_FILES['parent_image']['name'])) ? $_FILES['parent_image']['name'] : '';
        if ($image) {
            move_uploaded_file($_FILES['parent_image']['tmp_name'], $target_dir . $image);
        }
        $query = "INSERT INTO parent_services (parent_service_name, image) VALUES (?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $parent_service_name, $image);
        $stmt->execute();
        header("Location: manage_services.php?msg=parent_added&tab=parent");
        exit();
    } elseif ($action === 'update_parent') {
        $id = $_POST['id'];
        $parent_service_name = $_POST['parent_service_name'];
        $current_image = $_POST['current_image'];
        $image = $current_image;
        if (isset($_FILES['parent_image']) && $_FILES['parent_image']['error'] == UPLOAD_ERR_OK && $_FILES['parent_image']['name']) {
            $image = $_FILES['parent_image']['name'];
            move_uploaded_file($_FILES['parent_image']['tmp_name'], $target_dir . $image);
        }
        $query = "UPDATE parent_services SET parent_service_name = ?, image = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssi", $parent_service_name, $image, $id);
        $stmt->execute();
        header("Location: manage_services.php?msg=parent_updated&tab=parent");
        exit();
    } elseif ($action === 'delete_parent') {
        $id = $_POST['id'];
        $query = "DELETE FROM parent_services WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header("Location: manage_services.php?msg=parent_deleted&tab=parent");
        exit();
    }
    
    // --- Services CRUD ---
    elseif ($action === 'add_service') {
        $parent_service_id = $_POST['parent_service_id'];
        $service_name      = $_POST['service_name'];
        $description       = $_POST['description'];
        $image             = (!empty($_FILES['image']['name'])) ? $_FILES['image']['name'] : '';
        $additional_image1 = (!empty($_FILES['additional_image1']['name'])) ? $_FILES['additional_image1']['name'] : '';
        $additional_image2 = (!empty($_FILES['additional_image2']['name'])) ? $_FILES['additional_image2']['name'] : '';
        
        if ($image)             move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $image);
        if ($additional_image1)  move_uploaded_file($_FILES['additional_image1']['tmp_name'], $target_dir . $additional_image1);
        if ($additional_image2)  move_uploaded_file($_FILES['additional_image2']['tmp_name'], $target_dir . $additional_image2);
        
        $query = "INSERT INTO services (parent_service_id, service_name, description, image, additional_image1, additional_image2) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("isssss", $parent_service_id, $service_name, $description, $image, $additional_image1, $additional_image2);
        $stmt->execute();
        header("Location: manage_services.php?msg=service_added&tab=service");
        exit();
    } elseif ($action === 'update_service') {
        $id = $_POST['id'];
        $parent_service_id = $_POST['parent_service_id'];
        $service_name      = $_POST['service_name'];
        $description       = $_POST['description'];
        $current_image             = $_POST['current_image'];
        $current_additional_image1 = $_POST['current_additional_image1'];
        $current_additional_image2 = $_POST['current_additional_image2'];
        
        $image = $current_image;
        if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK && $_FILES['image']['name']) {
            $image = $_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $image);
        }
        $additional_image1 = $current_additional_image1;
        if (isset($_FILES['additional_image1']) && $_FILES['additional_image1']['error'] == UPLOAD_ERR_OK && $_FILES['additional_image1']['name']) {
            $additional_image1 = $_FILES['additional_image1']['name'];
            move_uploaded_file($_FILES['additional_image1']['tmp_name'], $target_dir . $additional_image1);
        }
        $additional_image2 = $current_additional_image2;
        if (isset($_FILES['additional_image2']) && $_FILES['additional_image2']['error'] == UPLOAD_ERR_OK && $_FILES['additional_image2']['name']) {
            $additional_image2 = $_FILES['additional_image2']['name'];
            move_uploaded_file($_FILES['additional_image2']['tmp_name'], $target_dir . $additional_image2);
        }
        $query = "UPDATE services SET parent_service_id = ?, service_name = ?, description = ?, image = ?, additional_image1 = ?, additional_image2 = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("isssssi", $parent_service_id, $service_name, $description, $image, $additional_image1, $additional_image2, $id);
        $stmt->execute();
        header("Location: manage_services.php?msg=service_updated&tab=service");
        exit();
    } elseif ($action === 'delete_service') {
        $id = $_POST['id'];
        $query = "DELETE FROM services WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header("Location: manage_services.php?msg=service_deleted&tab=service");
        exit();
    }
}

// Flush the output buffer after POST handling (if no redirection occurred)
ob_end_flush();

include 'includes/header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manage Services</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- Bootstrap Bundle (includes Popper) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div class="container my-5">
  <!-- SweetAlert Messages -->
  <script>
    $(document).ready(function() {
      const urlParams = new URLSearchParams(window.location.search);
      const msg = urlParams.get('msg');
      if (msg) {
        let text = '';
        if (msg === 'parent_added') text = 'Parent service added successfully!';
        else if (msg === 'parent_updated') text = 'Parent service updated successfully!';
        else if (msg === 'parent_deleted') text = 'Parent service deleted successfully!';
        else if (msg === 'service_added') text = 'Service added successfully!';
        else if (msg === 'service_updated') text = 'Service updated successfully!';
        else if (msg === 'service_deleted') text = 'Service deleted successfully!';
        if (text) {
          Swal.fire({
            icon: 'success',
            title: text,
            showConfirmButton: false,
            timer: 1500
          });
        }
      }
    });
  </script>

  <!-- Nav Tabs for Parent Services and Services -->
  <ul class="nav nav-tabs" id="manageTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <a class="nav-link" id="parent-tab" data-bs-toggle="tab" href="#parentTab" role="tab" aria-controls="parentTab" aria-selected="true">Parent Services</a>
    </li>
    <li class="nav-item" role="presentation">
      <a class="nav-link" id="services-tab" data-bs-toggle="tab" href="#servicesTab" role="tab" aria-controls="servicesTab" aria-selected="false">Services</a>
    </li>
  </ul>
  <div class="tab-content" id="manageTabsContent">
    <!-- Parent Services Tab -->
    <div class="tab-pane fade" id="parentTab" role="tabpanel" aria-labelledby="parent-tab">
      <h1 class="mt-4 text-center">Manage Parent Services</h1>
      <!-- Parent Service Form -->
      <div class="card p-4 mb-5">
        <h4 id="parentFormTitle">Add New Parent Service</h4>
        <form id="parentServiceForm" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="action" id="parentFormAction" value="add_parent">
          <input type="hidden" name="id" id="parentServiceId" value="">
          <input type="hidden" name="current_image" id="currentParentImage" value="">
          <div class="mb-3">
            <label for="parent_service_name" class="form-label">Parent Service Name</label>
            <input type="text" name="parent_service_name" id="parent_service_name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="parent_image" class="form-label">Parent Service Image</label>
            <input type="file" name="parent_image" id="parent_image" class="form-control">
            <div id="currentParentImageDisplay"></div>
          </div>
          <button type="submit" class="btn btn-primary" id="parentSubmitButton">Add Parent Service</button>
          <button type="button" class="btn btn-secondary" id="cancelParentUpdate" style="display:none;">Cancel</button>
        </form>
      </div>
      
      <!-- Existing Parent Services with Search & Pagination -->
      <h2 id="existingParentServices" class="mb-3">Existing Parent Services</h2>
      <form method="GET" class="mb-3" id="parentSearchForm">
        <input type="hidden" name="tab" value="parent">
        <div class="input-group">
          <input type="text" name="parent_search" id="parentSearchInput" class="form-control" placeholder="Search Parent Services" value="<?= htmlspecialchars(isset($_GET['parent_search']) ? $_GET['parent_search'] : '') ?>">
          <button class="btn btn-outline-secondary" type="submit">Search</button>
        </div>
      </form>
      <!-- Parent Content Container for AJAX pagination -->
      <div id="parentContent">
        <?php
          // Initial load of parent services (same as non-AJAX load)
          $parent_search = isset($_GET['parent_search']) ? $conn->real_escape_string($_GET['parent_search']) : '';
          $parent_page = 1;
          $parent_limit = 5;
          $parent_offset = ($parent_page - 1) * $parent_limit;
          $parentQuery = "SELECT * FROM parent_services";
          if ($parent_search) {
              $parentQuery .= " WHERE parent_service_name LIKE '%$parent_search%'";
          }
          $parentQuery .= " ORDER BY created_at DESC LIMIT $parent_limit OFFSET $parent_offset";
          $parentCountQuery = "SELECT COUNT(*) as total FROM parent_services";
          if ($parent_search) {
              $parentCountQuery .= " WHERE parent_service_name LIKE '%$parent_search%'";
          }
          $parentCountResult = $conn->query($parentCountQuery);
          $parentTotalRows = $parentCountResult->fetch_assoc()['total'];
          $parentTotalPages = ceil($parentTotalRows / $parent_limit);
          $parentServicesResult = $conn->query($parentQuery);
          $parentServices = $parentServicesResult->fetch_all(MYSQLI_ASSOC);
        ?>
        <table class="table table-bordered mb-3">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Parent Service Name</th>
              <th>Image</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="parentServicesTable">
            <?php if ($parentServices): ?>
              <?php foreach ($parentServices as $parent): ?>
                <tr data-id="<?= $parent['id'] ?>"
                    data-parent_service_name="<?= htmlspecialchars($parent['parent_service_name']) ?>"
                    data-image="<?= $parent['image'] ?>">
                  <td><?= $parent['id'] ?></td>
                  <td><?= htmlspecialchars($parent['parent_service_name']) ?></td>
                  <td>
                    <?php if ($parent['image']): ?>
                      <img src="uploads/<?= $parent['image'] ?>" width="50">
                    <?php else: ?>
                      <span>No Image</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <button type="button" class="btn btn-sm btn-success editParentButton">Edit</button>
                    <form method="POST" class="d-inline deleteParentForm">
                      <input type="hidden" name="action" value="delete_parent">
                      <input type="hidden" name="id" value="<?= $parent['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="4" class="text-center">No parent services found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
        <nav>
          <ul class="pagination">
            <?php if ($parent_page > 1): ?>
              <li class="page-item">
                <a class="page-link parentPaginationLink" href="#" data-page="<?= $parent_page-1 ?>">Previous</a>
              </li>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $parentTotalPages; $i++): ?>
              <li class="page-item <?= ($i == $parent_page) ? 'active' : '' ?>">
                <a class="page-link parentPaginationLink" href="#" data-page="<?= $i ?>"><?= $i ?></a>
              </li>
            <?php endfor; ?>
            <?php if ($parent_page < $parentTotalPages): ?>
              <li class="page-item">
                <a class="page-link parentPaginationLink" href="#" data-page="<?= $parent_page+1 ?>">Next</a>
              </li>
            <?php endif; ?>
          </ul>
        </nav>
      </div>
    </div>
    
    <!-- Services Tab -->
    <div class="tab-pane fade" id="servicesTab" role="tabpanel" aria-labelledby="services-tab">
      <h1 class="mt-4 text-center">Manage Services</h1>
      <!-- Services Form -->
      <div class="card p-4 mb-5">
        <h4 id="serviceFormTitle">Add New Service</h4>
        <form id="serviceForm" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="action" id="serviceFormAction" value="add_service">
          <input type="hidden" name="id" id="serviceId" value="">
          <input type="hidden" name="current_image" id="currentServiceImage" value="">
          <input type="hidden" name="current_additional_image1" id="currentServiceAdditionalImage1" value="">
          <input type="hidden" name="current_additional_image2" id="currentServiceAdditionalImage2" value="">
          <div class="mb-3">
            <label for="parent_service_id" class="form-label">Select Parent Service</label>
            <select name="parent_service_id" id="parent_service_id" class="form-control" required>
              <option value="">Select Parent Service</option>
              <?php 
                $dropdownQuery = "SELECT * FROM parent_services ORDER BY parent_service_name ASC";
                $dropdownResult = $conn->query($dropdownQuery);
                while ($row = $dropdownResult->fetch_assoc()):
              ?>
                <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['parent_service_name']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="service_name" class="form-label">Service Name</label>
            <input type="text" name="service_name" id="service_name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control" required></textarea>
          </div>
          <div class="mb-3">
            <label for="image" class="form-label">Main Image</label>
            <input type="file" name="image" id="image" class="form-control">
            <div id="currentServiceImageDisplay"></div>
          </div>
          <div class="mb-3">
            <label for="additional_image1" class="form-label">Additional Image 1</label>
            <input type="file" name="additional_image1" id="additional_image1" class="form-control">
            <div id="currentServiceAdditionalImage1Display"></div>
          </div>
          <div class="mb-3">
            <label for="additional_image2" class="form-label">Additional Image 2</label>
            <input type="file" name="additional_image2" id="additional_image2" class="form-control">
            <div id="currentServiceAdditionalImage2Display"></div>
          </div>
          <button type="submit" class="btn btn-primary" id="serviceSubmitButton">Add Service</button>
          <button type="button" class="btn btn-secondary" id="cancelServiceUpdate" style="display:none;">Cancel</button>
        </form>
      </div>
      
      <!-- Existing Services with Search & Pagination -->
      <h2 id="existingServices" class="mb-3">Existing Services</h2>
      <form method="GET" class="mb-3" id="serviceSearchForm">
        <input type="hidden" name="tab" value="service">
        <div class="input-group">
          <input type="text" name="service_search" id="serviceSearchInput" class="form-control" placeholder="Search Services" value="<?= htmlspecialchars(isset($_GET['service_search']) ? $_GET['service_search'] : '') ?>">
          <button class="btn btn-outline-secondary" type="submit">Search</button>
        </div>
      </form>
      <!-- Service Content Container for AJAX pagination -->
      <div id="serviceContent">
        <?php
          $service_search = isset($_GET['service_search']) ? $conn->real_escape_string($_GET['service_search']) : '';
          $service_page = 1;
          $service_limit = 5;
          $service_offset = ($service_page - 1) * $service_limit;
          $serviceQuery = "SELECT s.*, p.parent_service_name FROM services s LEFT JOIN parent_services p ON s.parent_service_id = p.id";
          if ($service_search) {
              $serviceQuery .= " WHERE (s.service_name LIKE '%$service_search%' OR s.description LIKE '%$service_search%' OR p.parent_service_name LIKE '%$service_search%')";
          }
          $serviceQuery .= " ORDER BY s.created_at DESC LIMIT $service_limit OFFSET $service_offset";
          $serviceCountQuery = "SELECT COUNT(*) as total FROM services s LEFT JOIN parent_services p ON s.parent_service_id = p.id";
          if ($service_search) {
              $serviceCountQuery .= " WHERE (s.service_name LIKE '%$service_search%' OR s.description LIKE '%$service_search%' OR p.parent_service_name LIKE '%$service_search%')";
          }
          $serviceCountResult = $conn->query($serviceCountQuery);
          $serviceTotalRows = $serviceCountResult->fetch_assoc()['total'];
          $serviceTotalPages = ceil($serviceTotalRows / $service_limit);
          $servicesResult = $conn->query($serviceQuery);
          $services = $servicesResult->fetch_all(MYSQLI_ASSOC);
        ?>
        <table class="table table-bordered mb-3">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Parent Service</th>
              <th>Service Name</th>
              <th>Description</th>
              <th>Main Image</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="servicesTable">
            <?php if ($services): ?>
              <?php foreach ($services as $service): ?>
                <tr data-id="<?= $service['id'] ?>"
                    data-parent_service_id="<?= $service['parent_service_id'] ?>"
                    data-service_name="<?= htmlspecialchars($service['service_name']) ?>"
                    data-description="<?= htmlspecialchars($service['description']) ?>"
                    data-image="<?= $service['image'] ?>"
                    data-additional_image1="<?= $service['additional_image1'] ?>"
                    data-additional_image2="<?= $service['additional_image2'] ?>">
                  <td><?= $service['id'] ?></td>
                  <td><?= htmlspecialchars($service['parent_service_name']) ?></td>
                  <td><?= htmlspecialchars($service['service_name']) ?></td>
                  <td><?= htmlspecialchars($service['description']) ?></td>
                  <td>
                    <?php if ($service['image']): ?>
                      <img src="uploads/<?= $service['image'] ?>" width="50">
                    <?php else: ?>
                      <span>No Image</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <button type="button" class="btn btn-sm btn-success editServiceButton">Edit</button>
                    <form method="POST" class="d-inline deleteServiceForm">
                      <input type="hidden" name="action" value="delete_service">
                      <input type="hidden" name="id" value="<?= $service['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="6" class="text-center">No services found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
        <nav>
          <ul class="pagination">
            <?php if ($service_page > 1): ?>
              <li class="page-item">
                <a class="page-link servicePaginationLink" href="#" data-page="<?= $service_page-1 ?>">Previous</a>
              </li>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $serviceTotalPages; $i++): ?>
              <li class="page-item <?= ($i == $service_page) ? 'active' : '' ?>">
                <a class="page-link servicePaginationLink" href="#" data-page="<?= $i ?>"><?= $i ?></a>
              </li>
            <?php endfor; ?>
            <?php if ($service_page < $serviceTotalPages): ?>
              <li class="page-item">
                <a class="page-link servicePaginationLink" href="#" data-page="<?= $service_page+1 ?>">Next</a>
              </li>
            <?php endif; ?>
          </ul>
        </nav>
      </div>
    </div>
  </div>
</div>

<!-- JavaScript for Tab Persistence, AJAX Pagination and Edit/Cancel actions -->
<script>
document.addEventListener("DOMContentLoaded", function() {
  // Activate the correct tab based on the URL parameter "tab"
  const urlParams = new URLSearchParams(window.location.search);
  const activeTab = urlParams.get('tab');
  if (activeTab) {
    const triggerEl = document.querySelector('a[data-bs-toggle="tab"][href="#' + (activeTab === 'parent' ? 'parentTab' : 'servicesTab') + '"]');
    if (triggerEl) {
      var tab = new bootstrap.Tab(triggerEl);
      tab.show();
    }
  } else {
    // Default: show Parent Services tab
    var defaultTab = new bootstrap.Tab(document.querySelector('a[href="#parentTab"]'));
    defaultTab.show();
  }
  
  // SweetAlert confirmation for delete operations
  $(document).on('submit', '.deleteParentForm, .deleteServiceForm', function(e) {
    e.preventDefault();
    const form = this;
    Swal.fire({
      title: 'Are you sure?',
      text: "This action cannot be undone!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, delete it!',
      cancelButtonText: 'Cancel'
    }).then((result) => {
      if (result.isConfirmed) {
        form.submit();
      }
    });
  });

  // AJAX for Parent Pagination
  $(document).on('click', '.parentPaginationLink', function(e){
    e.preventDefault();
    var page = $(this).data('page');
    var search = $('#parentSearchInput').val();
    $.ajax({
      url: 'manage_services.php',
      data: { ajax: 'parent', parent_page: page, parent_search: search },
      beforeSend: function(){
         $('#parentContent').fadeOut(200);
      },
      success: function(data){
         $('#parentContent').html(data).fadeIn(200);
      }
    });
  });

  // AJAX for Service Pagination
  $(document).on('click', '.servicePaginationLink', function(e){
    e.preventDefault();
    var page = $(this).data('page');
    var search = $('#serviceSearchInput').val();
    $.ajax({
      url: 'manage_services.php',
      data: { ajax: 'service', service_page: page, service_search: search },
      beforeSend: function(){
         $('#serviceContent').fadeOut(200);
      },
      success: function(data){
         $('#serviceContent').html(data).fadeIn(200);
      }
    });
  });

  // Parent Services Edit / Cancel
  $('.editParentButton').click(function() {
    const row = $(this).closest('tr');
    const id = row.data('id');
    const parentName = row.data('parent_service_name');
    const image = row.data('image');
    
    $('#parentServiceId').val(id);
    $('#parent_service_name').val(parentName);
    $('#parentFormAction').val('update_parent');
    $('#parentFormTitle').text('Update Parent Service');
    $('#parentSubmitButton').text('Update Parent Service');
    $('#cancelParentUpdate').show();
    $('#currentParentImage').val(image);
    let imageDisplay = image ? '<img src="uploads/' + image + '" width="50">' : 'No Image';
    $('#currentParentImageDisplay').html('Current: ' + imageDisplay);
    $('html, body').animate({ scrollTop: $("#parentServiceForm").offset().top }, 500);
  });

  $('#cancelParentUpdate').click(function() {
    $('#parentServiceForm')[0].reset();
    $('#parentFormAction').val('add_parent');
    $('#parentServiceId').val('');
    $('#parentFormTitle').text('Add New Parent Service');
    $('#parentSubmitButton').text('Add Parent Service');
    $('#cancelParentUpdate').hide();
    $('#currentParentImageDisplay').html('');
  });
  
  // Services Edit / Cancel
  $('.editServiceButton').click(function() {
    const row = $(this).closest('tr');
    const id = row.data('id');
    const parentId = row.data('parent_service_id');
    const serviceName = row.data('service_name');
    const description = row.data('description');
    const image = row.data('image');
    const additionalImage1 = row.data('additional_image1');
    const additionalImage2 = row.data('additional_image2');

    $('#serviceId').val(id);
    $('#parent_service_id').val(parentId);
    $('#service_name').val(serviceName);
    $('#description').val(description);
    $('#serviceFormAction').val('update_service');
    $('#serviceFormTitle').text('Update Service');
    $('#serviceSubmitButton').text('Update Service');
    $('#cancelServiceUpdate').show();

    $('#currentServiceImage').val(image);
    $('#currentServiceAdditionalImage1').val(additionalImage1);
    $('#currentServiceAdditionalImage2').val(additionalImage2);

    let imageDisplay = image ? '<img src="uploads/' + image + '" width="50">' : 'No Image';
    let additionalImage1Display = additionalImage1 ? '<img src="uploads/' + additionalImage1 + '" width="50">' : 'No Image';
    let additionalImage2Display = additionalImage2 ? '<img src="uploads/' + additionalImage2 + '" width="50">' : 'No Image';

    $('#currentServiceImageDisplay').html('Current: ' + imageDisplay);
    $('#currentServiceAdditionalImage1Display').html('Current: ' + additionalImage1Display);
    $('#currentServiceAdditionalImage2Display').html('Current: ' + additionalImage2Display);
    $('html, body').animate({ scrollTop: $("#serviceForm").offset().top }, 500);
  });

  $('#cancelServiceUpdate').click(function() {
    $('#serviceForm')[0].reset();
    $('#serviceFormAction').val('add_service');
    $('#serviceId').val('');
    $('#serviceFormTitle').text('Add New Service');
    $('#serviceSubmitButton').text('Add Service');
    $('#cancelServiceUpdate').hide();
    $('#currentServiceImageDisplay, #currentServiceAdditionalImage1Display, #currentServiceAdditionalImage2Display').html('');
  });
});
</script>
<?php include 'includes/footer.php'; ?>
</body>
</html>
