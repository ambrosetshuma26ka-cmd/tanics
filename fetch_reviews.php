<?php
// Include your database connection and other necessary files

$limit = 3; 
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Fetch reviews for the current page
$query = "SELECT * FROM reviews ORDER BY created_at DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

// Output the reviews HTML
while ($row = $result->fetch_assoc()) {
    echo '<div class="review card p-3 mb-3">
            <div class="content">
                <h5 class="mb-1">' . htmlspecialchars($row['name']) . '</h5>
                <p class="text-warning mb-1">' . str_repeat('<i class="fas fa-star"></i>', $row['rating']) . '</p>
                <p class="mb-1">' . htmlspecialchars($row['review']) . '</p>
                <small class="text-muted">' . date('F j, Y, g:i a', strtotime($row['created_at'])) . '</small>
            </div>
        </div>';
}

// Get total pages for pagination
$countQuery = "SELECT COUNT(*) as total FROM reviews";
$countResult = $conn->query($countQuery);
$countRow = $countResult->fetch_assoc();
$totalReviews = $countRow['total'];
$totalPages = ceil($totalReviews / $limit);

// Output pagination HTML
for ($i = 1; $i <= $totalPages; $i++) {
    echo '<li class="page-item ' . ($i == $page ? 'active' : '') . '" id="page-' . $i . '">
            <a class="page-link" href="javascript:void(0)" onclick="loadPage(' . $i . ')">' . $i . '</a>
          </li>';
}
?>
