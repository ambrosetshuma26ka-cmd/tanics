<?php
include 'includes/header.php';
include 'includes/db_connection.php';
include 'mail-config.php';

// Pagination setup
$limit = 3;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Fetch reviews with pagination
$query = "SELECT * FROM reviews ORDER BY created_at DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

// Get total reviews count for pagination
$countQuery = "SELECT COUNT(*) as total FROM reviews";
$countResult = $conn->query($countQuery);
$countRow = $countResult->fetch_assoc();
$totalReviews = $countRow['total'];
$totalPages = ceil($totalReviews / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Customer Reviews</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  <!-- SweetAlert2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
  <style>
    /* Global Styles & Typography */
    body {
      font-family: 'Arial', sans-serif;
      background-color: #f1f3f5;
      color: #343a40;
      margin: 0;
      padding: 20px;
    }
    h2, h4 {
      color: #343a40;
    }
    .container {
      max-width: 1200px;
      margin: 0 auto;
    }
    /* Container for the review page with smooth fade */
    .review-container {
      transition: opacity 0.5s ease-in-out;
    }
    .review-container.fade-out {
      opacity: 0;
    }
    .review-container.fade-in {
      opacity: 1;
    }
    /* Review Form Card */
    .review-form-card {
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      background: #fff;
      padding: 25px;
      margin-bottom: 30px;
    }
    .review-form-card h4 {
      margin-bottom: 20px;
    }
    /* Star Rating */
    .star-rating i {
      cursor: pointer;
      font-size: 1.8rem;
      color: #ccc;
      transition: color 0.2s;
    }
    .star-rating .selected {
      color: #ffc107;
    }
    /* Review Display Card */
    .review-card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.08);
      background: #fff;
      padding: 20px;
      margin-bottom: 20px;
    }
    .review-card .review-header {
      display: flex;
      align-items: center;
      gap: 15px;
      margin-bottom: 10px;
    }
    /* Avatar as Initial */
    .avatar {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background-color: #6c757d;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      color: #fff;
      text-transform: uppercase;
    }
    .review-card .reviewer-name {
      font-weight: bold;
      font-size: 1.1rem;
    }
    .review-card .review-date {
      font-size: 0.9rem;
      color: #6c757d;
    }
    .review-card .review-rating {
      color: #ffc107;
      margin-bottom: 10px;
    }
    /* Emoji Picker */
    .emoji-picker {
      position: absolute;
      display: none;
      z-index: 1000;
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 10px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .emoji-picker button {
      background: none;
      border: none;
      font-size: 1.8rem;
      margin: 2px;
      cursor: pointer;
      transition: transform 0.2s;
    }
    .emoji-picker button:hover {
      transform: scale(1.2);
    }
    /* Pagination */
    .pagination {
      justify-content: center;
      margin-top: 20px;
    }
    .page-item a {
      cursor: pointer;
    }
  </style>
</head>
<body>

<div class="container review-container">
  <h2 class="text-center mb-4">Customer Reviews</h2>
  
  <!-- Write a Review Form -->
  <div class="row">
    <div class="col-md-5">
      <div class="review-form-card">
        <h4>Write a Review</h4>
        <form action="submit_review.php" method="POST" id="reviewForm">
          <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="Your name" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email (optional)</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Your email address">
          </div>
          <div class="mb-3">
            <label for="rating" class="form-label">Rating</label>
            <div class="star-rating" id="ratingStars">
              <?php for ($i = 1; $i <= 10; $i++): ?>
                <i class="fa fa-star" data-value="<?= $i ?>"></i>
              <?php endfor; ?>
            </div>
            <input type="hidden" id="rating" name="rating" required>
          </div>
          <div class="mb-3 position-relative">
            <label for="review" class="form-label">Review</label>
            <textarea class="form-control" id="review" name="review" rows="4" placeholder="Share your experience..." required></textarea>
          </div>
          <button type="submit" class="btn btn-primary w-100">
            <i class="fas fa-paper-plane"></i> Submit Review
          </button>
        </form>
      </div>
    </div>
    
    <!-- Display Reviews -->
    <div class="col-md-7">
      <h4 class="mb-3">Recent Reviews</h4>
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="review-card">
          <div class="review-header">
            <div class="avatar">
              <?= strtoupper(substr($row['name'], 0, 1)) ?>
            </div>
            <div>
              <div class="reviewer-name"><?= htmlspecialchars($row['name']) ?></div>
              <div class="review-date"><?= date('F j, Y, g:i a', strtotime($row['created_at'])) ?></div>
            </div>
          </div>
          <div class="review-rating text-warning mb-2">
            <?= str_repeat('<i class="fas fa-star"></i>', $row['rating']) ?>
          </div>
          <p><?= htmlspecialchars($row['review']) ?></p>
        </div>
      <?php endwhile; ?>
      
      <!-- Pagination -->
      <nav>
        <ul class="pagination">
          <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
              <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
            </li>
          <?php endfor; ?>
        </ul>
      </nav>
    </div>
  </div>
  
  <!-- Emoji Picker -->
  <div class="emoji-picker" id="emojiPicker">
    <button type="button">😀</button>
    <button type="button">😂</button>
    <button type="button">😍</button>
    <button type="button">😢</button>
    <button type="button">😎</button>
    <button type="button">👍</button>
    <button type="button">👎</button>
    <button type="button">🙏</button>
    <button type="button">😱</button>
    <button type="button">🤔</button>
    <button type="button">😇</button>
    <button type="button">🤩</button>
  </div>
</div>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script>
// STAR RATING INTERACTION
document.querySelectorAll('.star-rating i').forEach(star => {
  star.addEventListener('click', function () {
    const rating = this.getAttribute('data-value');
    document.getElementById('rating').value = rating;
    document.querySelectorAll('.star-rating i').forEach(s => s.classList.remove('selected'));
    for (let i = 0; i < rating; i++) {
      document.querySelectorAll('.star-rating i')[i].classList.add('selected');
    }
  });
});

// Check if the review was successfully submitted
// (Assumes submit_review.php redirects to reviews.php?review=success)
document.addEventListener("DOMContentLoaded", function() {
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get('review') === 'success') {
    Swal.fire({
      title: 'Review submitted successfully!',
      icon: 'success',
      timer: 1500,
      showConfirmButton: false
    });
  }
});

// EMOJI PICKER INTERACTION
const reviewInput = document.getElementById('review');
const emojiPicker = document.getElementById('emojiPicker');

reviewInput.addEventListener('focus', function() {
  emojiPicker.style.display = 'block';
});

document.querySelectorAll('.emoji-picker button').forEach(button => {
  button.addEventListener('click', function() {
    reviewInput.value += button.textContent;
    emojiPicker.style.display = 'none';
  });
});

document.body.addEventListener('click', function(event) {
  if (!event.target.closest('#review') && !event.target.closest('#emojiPicker')) {
    emojiPicker.style.display = 'none';
  }
});

// PAGINATION FADE-OUT ANIMATION
document.querySelectorAll('.pagination .page-link').forEach(pageLink => {
  pageLink.addEventListener('click', function(event) {
    event.preventDefault();
    const page = this.getAttribute('href').split('=')[1];
    const reviewContainer = document.querySelector('.review-container');
    reviewContainer.classList.add('fade-out');
    setTimeout(() => {
      window.location.href = "?page=" + page;
    }, 500);
  });
});
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
