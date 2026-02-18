<?php
include('includes/db_connection.php');

if (!isset($_GET['type']) || !isset($_GET['id'])) {
    die("Invalid request.");
}

$type = $_GET['type'];
$id = intval($_GET['id']); // Ensure ID is an integer

$update_success = false;

// Fetch the relevant entry
switch ($type) {
    case 'homepage_content':
        $query = "SELECT * FROM homepage_content WHERE id = $id";
        break;
    case 'video':
        $query = "SELECT * FROM video WHERE id = $id";
        break;
    case 'project':
        $query = "SELECT * FROM projects WHERE id = $id";
        break;
    case 'client':
        $query = "SELECT * FROM clients WHERE id = $id";
        break;
    default:
        die("Invalid type.");
}

$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Entry not found.");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    switch ($type) {
        case 'homepage_content':
            $title = mysqli_real_escape_string($conn, $_POST['title']);
            $description = mysqli_real_escape_string($conn, $_POST['description']);
            
            // Check if a new image is uploaded
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $image_name = $_FILES['image']['name'];
                $tmp_name = $_FILES['image']['tmp_name'];
                $ext = pathinfo($image_name, PATHINFO_EXTENSION);
                $new_filename = time() . '_' . uniqid() . '.' . $ext;
                $upload_path = 'uploads/' . $new_filename;
                
                if (move_uploaded_file($tmp_name, $upload_path)) {
                    // Optionally remove the old image if exists
                    if (!empty($data['image_path']) && file_exists($data['image_path'])) {
                        unlink($data['image_path']);
                    }
                    $sql = "UPDATE homepage_content SET title='$title', description='$description', image_path='$upload_path' WHERE id=$id";
                } else {
                    die("Error uploading image.");
                }
            } else {
                $sql = "UPDATE homepage_content SET title='$title', description='$description' WHERE id=$id";
            }
            break;
        case 'video':
            $title = mysqli_real_escape_string($conn, $_POST['title']);
            // Check if a new video is uploaded
            if (isset($_FILES['video']) && $_FILES['video']['error'] == 0) {
                $video_name = $_FILES['video']['name'];
                $tmp_name = $_FILES['video']['tmp_name'];
                $ext = pathinfo($video_name, PATHINFO_EXTENSION);
                $new_filename = time() . '_' . uniqid() . '.' . $ext;
                $upload_path = 'uploads/' . $new_filename;
                
                if (move_uploaded_file($tmp_name, $upload_path)) {
                    // Optionally remove the old video if exists
                    if (!empty($data['video']) && file_exists($data['video'])) {
                        unlink($data['video']);
                    }
                    $sql = "UPDATE video SET title='$title', video='$upload_path' WHERE id=$id";
                } else {
                    die("Error uploading video.");
                }
            } else {
                $sql = "UPDATE video SET title='$title' WHERE id=$id";
            }
            break;
        case 'project':
            $title = mysqli_real_escape_string($conn, $_POST['title']);
            $budget = mysqli_real_escape_string($conn, $_POST['budget']);
            $start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
            $end_date = mysqli_real_escape_string($conn, $_POST['end_date']);
            $client_id = mysqli_real_escape_string($conn, $_POST['client_id']);
            $sql = "UPDATE projects SET title='$title', budget='$budget', start_date='$start_date', end_date='$end_date', client_id='$client_id' WHERE id=$id";
            break;
        case 'client':
            $name = mysqli_real_escape_string($conn, $_POST['client_name']);
            $email = mysqli_real_escape_string($conn, $_POST['client_email']);
            $phone = mysqli_real_escape_string($conn, $_POST['client_phone']);
            $sql = "UPDATE clients SET name='$name', email='$email', phone='$phone' WHERE id=$id";
            break;
        default:
            die("Invalid update.");
    }

    if (mysqli_query($conn, $sql)) {
        $update_success = true;
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit <?= ucfirst($type) ?></title>
    <!-- Bootstrap CSS for improved design -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- SweetAlert2 for success messages -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Edit <?= ucfirst($type) ?></h2>
    <form method="POST" enctype="multipart/form-data">
        <?php if ($type === 'homepage_content'): ?>
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" class="form-control" value="<?= htmlspecialchars($data['title']) ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" class="form-control"><?= htmlspecialchars($data['description']) ?></textarea>
            </div>
            <div class="form-group">
                <label for="image">Upload Image</label>
                <input type="file" name="image" id="image" class="form-control-file">
                <?php if (!empty($data['image_path'])): ?>
                    <img src="<?= $data['image_path'] ?>" alt="Current Image" style="max-width: 200px; margin-top: 10px;">
                <?php endif; ?>
            </div>
        <?php elseif ($type === 'video'): ?>
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" class="form-control" value="<?= htmlspecialchars($data['title']) ?>" required>
            </div>
            <div class="form-group">
                <label for="video">Upload Video</label>
                <input type="file" name="video" id="video" class="form-control-file">
                <?php if (!empty($data['video'])): ?>
                    <video width="320" height="240" controls style="margin-top: 10px;">
                        <source src="<?= $data['video'] ?>" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                <?php endif; ?>
            </div>
        <?php elseif ($type === 'project'): ?>
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" class="form-control" value="<?= htmlspecialchars($data['title']) ?>" required>
            </div>
            <div class="form-group">
                <label for="budget">Budget</label>
                <input type="number" name="budget" id="budget" class="form-control" value="<?= htmlspecialchars($data['budget']) ?>" required>
            </div>
            <div class="form-group">
                <label for="start_date">Start Date</label>
                <input type="date" name="start_date" id="start_date" class="form-control" value="<?= htmlspecialchars($data['start_date']) ?>" required>
            </div>
            <div class="form-group">
                <label for="end_date">End Date</label>
                <input type="date" name="end_date" id="end_date" class="form-control" value="<?= htmlspecialchars($data['end_date']) ?>" required>
            </div>
            <div class="form-group">
                <label for="client_id">Client ID</label>
                <input type="number" name="client_id" id="client_id" class="form-control" value="<?= htmlspecialchars($data['client_id']) ?>" required>
            </div>
        <?php elseif ($type === 'client'): ?>
            <div class="form-group">
                <label for="client_name">Client Name</label>
                <input type="text" name="client_name" id="client_name" class="form-control" value="<?= htmlspecialchars($data['name']) ?>" required>
            </div>
            <div class="form-group">
                <label for="client_email">Client Email</label>
                <input type="email" name="client_email" id="client_email" class="form-control" value="<?= htmlspecialchars($data['email']) ?>" required>
            </div>
            <div class="form-group">
                <label for="client_phone">Client Phone</label>
                <input type="tel" name="client_phone" id="client_phone" class="form-control" value="<?= htmlspecialchars($data['phone']) ?>" required>
            </div>
        <?php endif; ?>
        <button type="submit" class="btn btn-primary">Update</button>
        <!-- Cancel button with the same redirection destination -->
        <a href="manage_homepage.php?tab=<?= $type ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php if ($update_success): ?>
<script>
    let timerInterval;
    Swal.fire({
        icon: 'success',
        title: 'Success',
        html: 'Record updated successfully!<br>Redirecting in <b></b> seconds.',
        timer: 4000,
        timerProgressBar: true,
        didOpen: () => {
            const b = Swal.getHtmlContainer().querySelector('b');
            timerInterval = setInterval(() => {
                b.textContent = Math.ceil(Swal.getTimerLeft() / 1000);
            }, 1000);
        },
        willClose: () => {
            clearInterval(timerInterval);
        }
    }).then((result) => {
        window.location.href = "manage_homepage.php?tab=<?= $type ?>";
    });
</script>
<?php endif; ?>
</body>
</html>
