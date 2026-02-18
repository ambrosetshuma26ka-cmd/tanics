<?php
include 'includes/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $imagePath = null;
    $videoPath = null;

    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image'];
        $targetDir = "uploads/";
        $imageFileName = time() . "_image_" . basename($image['name']);
        $imagePath = $targetDir . $imageFileName;
        move_uploaded_file($image['tmp_name'], $imagePath);
    }

    // Handle video upload
    if (!empty($_FILES['video']['name'])) {
        $video = $_FILES['video'];
        $videoFileName = time() . "_video_" . basename($video['name']);
        $videoPath = $targetDir . $videoFileName;
        move_uploaded_file($video['tmp_name'], $videoPath);
    }

    // Insert into database
    $sql = "INSERT INTO homepage_content (title, description, image_path, video_path) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $title, $description, $imagePath, $videoPath);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Content added successfully!',
            'newContentHTML' => "
                <div class='col-md-4'>
                    <div class='card'>
                        " . ($imagePath ? "<img src='$imagePath' class='card-img-top' alt='Image'>" : "") . "
                        <div class='card-body'>
                            <h5 class='card-title'>" . htmlspecialchars($title) . "</h5>
                            <p class='card-text'>" . htmlspecialchars($description) . "</p>
                        </div>
                        " . ($videoPath ? "
                        <div class='card-footer'>
                            <video controls class='w-100'>
                                <source src='$videoPath' type='video/mp4'>
                                Your browser does not support the video tag.
                            </video>
                        </div>" : "") . "
                    </div>
                </div>"
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add content.']);
    }
}
?>
