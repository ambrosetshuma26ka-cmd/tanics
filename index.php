<?php
// index.php
include 'includes/db_connection.php';
// Fetch homepage content for carousel
$contentSql = "SELECT * FROM homepage_content ORDER BY created_at DESC";
$contentResult = $conn->query($contentSql);

// Fetch video content
$videoSql = "SELECT * FROM video WHERE video IS NOT NULL ORDER BY uploaded_at DESC";
$videoResult = $conn->query($videoSql);

$statsSql = "
  SELECT 
    (SELECT COUNT(*) FROM projects) AS total_projects,
    (SELECT IFNULL(SUM(budget), 0) FROM projects) AS total_budget,
    (SELECT COUNT(*) FROM clients) AS total_clients
";
$statsResult = $conn->query($statsSql);
if ($statsResult) {
    $stats = $statsResult->fetch_assoc();
} else {
    // Handle query error if needed
    $stats = [
        'total_projects' => 0,
        'total_budget'   => 0,
        'total_clients'  => 0,
    ];
}

// Fetch services
$query = "SELECT * FROM services";
$result = $conn->query($query);
$services = $result->fetch_all(MYSQLI_ASSOC);
shuffle($services);
$randomServices = array_slice($services, 0, 3);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Primary Meta Tags -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tanics Engineering | Innovative Engineering Solutions & Project Management</title>
  <meta name="description" content="Tanics Engineering specializes in delivering innovative engineering solutions, comprehensive project management, and strategic consulting services to empower industries to overcome challenges and achieve excellence.">
  <meta name="keywords" content="Tanics Engineering, Engineering Solutions, Project Management, Consulting Services, Innovative Engineering, Industry Expertise">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="https://www.tanics.co.za/">

  <!-- Open Graph / Facebook -->
  <meta property="og:title" content="Tanics Engineering | Innovative Engineering Solutions & Project Management">
  <meta property="og:description" content="Tanics Engineering specializes in delivering innovative engineering solutions, comprehensive project management, and strategic consulting services.">
  <meta property="og:image" content="https://www.tanics.co.za/admin/uploads/og-image.jpg">
  <meta property="og:url" content="https://www.tanics.co.za/">
  <meta property="og:type" content="website">

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Tanics Engineering | Innovative Engineering Solutions & Project Management">
  <meta name="twitter:description" content="Tanics Engineering specializes in delivering innovative engineering solutions, comprehensive project management, and strategic consulting services.">
  <meta name="twitter:image" content="https://www.tanics.co.za/admin/uploads/og-image.jpg">

  <!-- Structured Data (JSON-LD) for Organization -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "Tanics Engineering",
    "url": "https://www.tanics.co.za/",
    "logo": "https://www.tanics.co.za/admin/uploads/logo.png",
    "sameAs": [
      "https://www.facebook.com/YourPage",
      "https://www.twitter.com/YourPage",
      "https://www.instagram.com/YourPage"
    ],
    "contactPoint": {
      "@type": "ContactPoint",
      "telephone": "+27-XXX-XXX-XXXX",
      "contactType": "Customer Service"
    }
  }
  </script>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- AOS Animation CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
  <!-- Custom Styles -->
  <link rel="stylesheet" href="css/styles.css">
  <style>
    /* Global Variables & Typography */
    :root {
      --primary-color: #007bff;
      --secondary-color: #6c757d;
      --accent-color: #ffc107;
      --background-color: #0d0d0d;
      --text-color: #e0e0e0;
    }
    body {
      font-family: 'Roboto', sans-serif;
      color: var(--text-color);
      background-color: var(--background-color);
      line-height: 1.6;
      margin: 0;
      padding: 0;
      background-image: url('admin/uploads/bg-pattern.png');
      background-size: cover;
      background-attachment: fixed;
    }
    h1, h2, h3, h4, h5 {
      font-weight: 700;
      color: var(--text-color);
    }
    section {
      padding: 60px 0;
    }
    .btn-primary {
      background-color: var(--primary-color);
      border: none;
      transition: background-color 0.3s ease;
    }
    .btn-primary:hover {
      background-color: #0056b3;
    }
    /* IMAGE CAROUSEL */
    .carousel-inner img {
      height: 400px;
      object-fit: cover;
    }
    @media (max-width: 768px) {
      .carousel-inner img { height: 300px; }
    }
    .carousel-caption {
      position: absolute;
      bottom: 20px;
      left: 20px;
      right: 20px;
      background: rgba(0,0,0,0.4);
      padding: 1rem;
      border-radius: 0.5rem;
      color: #fff;
    }
    /* ABOUT SECTION */
    #about p {
      font-size: 1.1rem;
    }
    /* INSIGHTS / STATISTICS */
    #statistics i {
      margin-bottom: 10px;
    }
    /* TESTIMONIALS */
    .testimonial-card {
      background: linear-gradient(135deg, #6c757d, #495057);
      border-radius: 15px;
      box-shadow: 0 10px 15px rgba(0,0,0,0.3);
      transition: transform 0.4s ease, box-shadow 0.4s ease;
    }
    .testimonial-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.4);
    }
    blockquote {
      font-size: 1.25rem;
      font-weight: 500;
      color: #fff;
    }
    footer {
      font-size: 1rem;
      color: #dcdcdc;
    }
    @media (max-width: 768px) {
      .testimonial-card { margin-bottom: 20px; }
    }
    /* ENGINEERING NEWS SECTION */
    #news {
      background-color: #1a1a1a;
    }
    #news .news-item {
      margin-bottom: 30px;
    }
    #news .news-item img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }
    #news .news-item h5 {
      margin-top: 15px;
      font-size: 1.25rem;
    }
    #news .news-item p {
      font-size: 0.95rem;
    }
  </style>
</head>
<body>
  <?php include 'includes/cookie_policy.php'; ?>

  <?php include 'includes/header.php'; ?>

  <!-- IMAGE CAROUSEL -->
  <div id="carousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <?php 
        $first = true; 
        while ($row = $contentResult->fetch_assoc()):
          $imagePath = 'admin/uploads/' . basename($row['image_path']);
      ?>
        <div class="carousel-item <?php echo $first ? 'active' : ''; ?>">
          <img src="<?php echo htmlspecialchars($imagePath); ?>" class="d-block w-100" alt="Carousel Image">
          <div class="carousel-caption">
            <h5><?php echo htmlspecialchars($row['title']); ?></h5>
            <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
          </div>
        </div>
      <?php 
        $first = false; 
        endwhile; 
      ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>

  <!-- ABOUT SECTION -->
  <section id="about" class="bg-light">
    <div class="container">
      <h2 class="text-center">About Tanics Engineering</h2>
      <p class="text-center">
        At Tanics, we specialize in delivering exceptional engineering solutions, project management expertise, and strategic consulting services.
        With a commitment to innovation and quality, we empower industries to overcome challenges and achieve excellence.
      </p>
      <div class="row text-center mt-5">
        <div class="col-md-12"><h3>Our Mission</h3></div>
        <div class="col-md-4" data-aos="zoom-in">
          <i class="bi bi-lightbulb-fill display-4 text-primary"></i>
          <h5>Innovation</h5>
          <p>Cutting-edge engineering solutions that drive progress.</p>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
          <i class="bi bi-gear-fill display-4 text-success"></i>
          <h5>Efficiency</h5>
          <p>Optimizing processes to enhance productivity and reduce waste.</p>
        </div>
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="400">
          <i class="bi bi-globe2 display-4 text-warning"></i>
          <h5>Sustainability</h5>
          <p>Engineering solutions that prioritize environmental responsibility.</p>
        </div>
        <div class="col-md-4 mt-4" data-aos="zoom-in" data-aos-delay="600">
          <i class="bi bi-people-fill display-4 text-danger"></i>
          <h5>Community</h5>
          <p>Empowering local communities through impactful projects.</p>
        </div>
        <div class="col-md-4 mt-4" data-aos="zoom-in" data-aos-delay="800">
          <i class="bi bi-shield-lock-fill display-4 text-info"></i>
          <h5>Reliability</h5>
          <p>Safety, quality, and consistency in every project we undertake.</p>
        </div>
      </div>
      <div class="text-center mt-4">
        <a href="about.php" class="btn btn-primary btn-lg">Learn More <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
  </section>

  <!-- ENGINEERING INSIGHTS SECTION -->
  <section id="statistics" class="bg-light">
    <div class="container text-center">
      <h2>Engineering Insights</h2>
      <p>Our extensive portfolio showcases cutting-edge solutions, industry expertise, and successful collaborations.</p>
      <div class="row mt-4">
        <div class="col-md-4" data-aos="fade-up">
          <i class="bi bi-briefcase-fill display-4 text-primary"></i>
          <h3><?php echo htmlspecialchars($stats['total_projects'] ?? 0); ?></h3>
          <p>Projects Completed</p>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
          <i class="bi bi-currency-dollar display-4 text-success"></i>
          <h3>R<?php echo number_format($stats['total_budget'] ?? 0, 2); ?></h3>
          <p>Total Budget Managed</p>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
          <i class="bi bi-people-fill display-4 text-warning"></i>
          <h3><?php echo htmlspecialchars($stats['total_clients'] ?? 0); ?></h3>
          <p>Clients Served</p>
        </div>
      </div>
      <div class="row mt-5">
        <div class="col-md-6" data-aos="zoom-in">
          <i class="bi bi-award display-4 text-danger"></i>
          <h5>Trusted Industry Leader</h5>
          <p>With a proven track record, we continue to lead in engineering excellence.</p>
        </div>
        <div class="col-md-6" data-aos="zoom-in" data-aos-delay="200">
          <i class="bi bi-lightning-charge-fill display-4 text-info"></i>
          <h5>Advanced Technologies</h5>
          <p>Integrating the latest advancements to ensure high-performance solutions.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- FEATURED VIDEOS SECTION -->
  <?php if ($videoResult && $videoResult->num_rows > 0): ?>
  <section id="videos" class="bg-light">
    <div class="container">
      <h2 class="text-center">Featured Videos</h2>
      <?php if ($videoResult->num_rows == 1): ?>
        <?php $videoRow = $videoResult->fetch_assoc(); ?>
        <div class="d-flex justify-content-center">
          <div class="col-md-8 text-center">
            <div class="video-card">
              <video controls class="w-100 rounded shadow">
                <source src="admin/<?php echo htmlspecialchars($videoRow['video']); ?>" type="video/mp4">
                Your browser does not support the video tag.
              </video>
              <h5 class="mt-3"><?php echo htmlspecialchars($videoRow['title']); ?></h5>
            </div>
          </div>
        </div>
      <?php else: ?>
        <div id="videoCarousel" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <?php $counter = 0; while ($videoRow = $videoResult->fetch_assoc()): ?>
              <?php if ($counter % 2 == 0): ?>
                <div class="carousel-item <?php echo $counter == 0 ? 'active' : ''; ?>">
                  <div class="row justify-content-center">
              <?php endif; ?>
                    <div class="col-md-6 mb-4">
                      <div class="video-card p-3 shadow rounded">
                        <video controls class="w-100 rounded">
                          <source src="admin/<?php echo htmlspecialchars($videoRow['video_path']); ?>" type="video/mp4">
                          Your browser does not support the video tag.
                        </video>
                        <h5 class="mt-2"><?php echo htmlspecialchars($videoRow['title']); ?></h5>
                        <p><?php echo htmlspecialchars($videoRow['description']); ?></p>
                      </div>
                    </div>
              <?php if ($counter % 2 == 1 || $counter == $videoResult->num_rows - 1): ?>
                  </div>
                </div>
              <?php endif; ?>
              <?php $counter++; endwhile; ?>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#videoCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#videoCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
          </button>
        </div>
      <?php endif; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- OUR SERVICES SECTION -->
  <?php if (!empty($randomServices)): ?>
  <section id="features" class="bg-light">
    <div class="container">
      <h2 class="text-center">Our Services</h2>
      <div class="row">
        <?php foreach ($randomServices as $service): ?>
          <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-lg border-0">
              <?php if (!empty($service['image'])): ?>
                <img src="admin/uploads/<?php echo htmlspecialchars($service['image']); ?>" class="card-img-top" alt="Service Image" style="object-fit: cover; height: 200px;">
              <?php endif; ?>
              <div class="card-body text-center d-flex flex-column">
                <h5 class="card-title"><?php echo htmlspecialchars($service['service_name']); ?></h5>
                <p class="card-text"><?php echo htmlspecialchars(substr($service['description'], 0, 100)) . '...'; ?></p>
                <a href="services_2.php?parent=<?php echo urlencode($service['service_name']); ?>" class="btn btn-info mt-auto">Learn More</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- TESTIMONIALS SECTION -->
  <section id="testimonials" class="bg-dark text-white">
    <div class="container">
      <h2 class="text-center mb-5">What Our Clients Say</h2>
      <div class="row mt-4">
        <div class="col-md-6">
          <div class="testimonial-card animated">
            <blockquote class="blockquote text-white p-4 rounded">
              <p class="mb-0">"Tanics Engineering exceeded our expectations with their innovative solutions and professionalism. Highly recommend!"</p>
              <footer class="blockquote-footer mt-2">John Doe, CEO of TechCorp</footer>
            </blockquote>
          </div>
        </div>
        <div class="col-md-6">
          <div class="testimonial-card animated">
            <blockquote class="blockquote text-white p-4 rounded">
              <p class="mb-0">"The team's expertise and attention to detail made all the difference. They delivered exceptional results on time."</p>
              <footer class="blockquote-footer mt-2">Jane Smith, Project Manager</footer>
            </blockquote>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SUBSCRIBE TO NEWSLETTER SECTION -->
  <section id="newsletter" class="bg-dark text-white">
    <div class="container text-center">
      <h2>Subscribe to Our Newsletter</h2>
      <p>Stay updated with the latest news and insights from Tanics Engineering.</p>
      <form id="subscribeForm">
        <div class="mb-3">
          <input type="email" id="email" class="form-control w-50 mx-auto" placeholder="Enter your email" required>
        </div>
        <button type="button" class="btn btn-primary" onclick="subscribe()">Subscribe</button>
      </form>
      <div id="successMessage" class="mt-3" style="display: none;">
        <i class="fas fa-check-circle text-success"></i> Subscription Successful!
      </div>
    </div>
  </section>

  <?php include 'includes/footer.php'; ?>

  <!-- jQuery and Bootstrap Bundle (includes Popper) -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- AOS Animation JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <!-- GSAP Animation JS -->
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.2/dist/gsap.min.js"></script>
  <script>
    // Initialize AOS for scroll animations
    AOS.init();

    // Newsletter subscription AJAX
    function subscribe() {
      const email = document.getElementById('email').value;
      if (email) {
        fetch('subscribe.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ email })
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            document.getElementById('successMessage').style.display = 'block';
          } else {
            alert('Subscription failed. Please try again.');
          }
        });
      } else {
        alert('Please enter a valid email address.');
      }
    }
  </script>
</body>
</html>
