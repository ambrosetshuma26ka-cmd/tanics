<?php
if ($_FILES['upload']) {
    $file = $_FILES['upload'];
    $uploadDirectory = "uploads/";

    // Ensure uploads directory exists
    if (!is_dir($uploadDirectory)) {
        mkdir($uploadDirectory, 0777, true);
    }

    $fileName = basename($file["name"]);
    $targetFilePath = $uploadDirectory . $fileName;

    // Move uploaded file
    if (move_uploaded_file($file["tmp_name"], $targetFilePath)) {
        $fileUrl = "uploads/" . $fileName;
        echo json_encode(["uploaded" => 1, "fileName" => $fileName, "url" => $fileUrl]);
    } else {
        echo json_encode(["uploaded" => 0, "error" => ["message" => "File upload failed!"]]);
    }
} else {
    echo json_encode(["uploaded" => 0, "error" => ["message" => "No file uploaded."]]);
}
?>
