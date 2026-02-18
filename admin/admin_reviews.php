<?php
include 'includes/admin_check.php';
include 'includes/db_connection.php';
include 'includes/header.php';

// Fetch all reviews with optional rating filter
$rating_filter = isset($_GET['rating']) && $_GET['rating'] !== '' ? (int)$_GET['rating'] : null;
$query = "SELECT * FROM reviews";
if ($rating_filter !== null) {
    $query .= " WHERE rating = $rating_filter";
}
$query .= " ORDER BY created_at DESC";
$result = $conn->query($query);
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Manage Reviews</h2>
    
    <!-- Rating Filter -->
    <form method="GET" class="mb-3">
        <label for="rating">Filter by Rating:</label>
        <select name="rating" id="rating" class="form-select" onchange="this.form.submit()">
            <option value="" <?= (is_null($rating_filter)) ? 'selected' : '' ?>>All Ratings</option>
            <?php for ($i = 1; $i <= 10; $i++): ?>
                <option value="<?= $i ?>" <?= ($rating_filter === $i) ? 'selected' : '' ?>><?= $i ?>/10</option>
            <?php endfor; ?>
        </select>
    </form>
    
    <table class="table table-striped table-responsive">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Rating</th>
                <th>Review</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= $row['rating'] ?>/10</td>
                    <td><?= htmlspecialchars($row['review']) ?></td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <form method="POST" action="delete_review.php" class="d-inline">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this review?');">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>