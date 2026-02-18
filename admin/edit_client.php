<?php
include 'includes/db_connection.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM clients WHERE id=$id");
$client = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $conn->query("UPDATE clients SET name='$name', email='$email', phone='$phone' WHERE id=$id");

    header("Location: clients.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-center mb-4">Edit Client</h2>
        <div class="card p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $client['name']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $client['email']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" value="<?php echo $client['phone']; ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Update Client</button>
                <a href="clients.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>
