<?php
include 'connect.php';

session_start();

$userName = '';

if (isset($_SESSION['Username'])) {
    $username = $_SESSION['Username'];
    $query = "SELECT name FROM users WHERE username = '$username'";
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $userName = htmlspecialchars($row['name']);
    }
}

$sql = "SELECT * FROM services";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Jskin | Services</title>
  <link rel="stylesheet" href="navbar_style.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    

    /* Main Content */
    .main-content {
      padding: 60px 40px;
      max-width: 100%;
      margin: auto;
    }

    .main-content h1 {
      font-size: 32px;
      margin-bottom: 30px;
      font-weight: 700;
      color: #222;
    }

    .service-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 32px;
    }

    .service-card {
      background: white;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
      display: flex;
      flex-direction: column;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .service-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 16px 32px rgba(0, 0, 0, 0.12);
    }

    .service-img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    .service-content {
      padding: 24px;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .service-title {
      font-size: 20px;
      font-weight: 600;
      color: #333;
    }

    .service-price {
      font-size: 18px;
      font-weight: bold;
      color: #9b793f;
    }

    .book-now {
      align-self: start;
      padding: 10px 20px;
      background-color: #2d3e30;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      font-weight: 500;
      transition: background-color 0.3s ease;
    }

    .book-now:hover {
      background-color: #3d5a45;
    }

        /* FOOTER */
    footer {
      background-color: #ffffffff;
      padding: 50px 60px;
      border-top: 1px solid #e0c89e;
      text-align: center;
    }

    footer h3 {
      font-size: 20px;
      margin-bottom: 15px;
    }

    footer .contact-info p {
      font-size: 14px;
      margin: 4px 0;
    }

  </style>
</head>
<body>

  <!-- Navigation -->
  <header class="navbar">
    <div class="logo">JSkin</div>
    <div class="nav-center">
      <a href="patient_dashboard.php">Home</a>
      <a href="#">Services</a>
      <a href="video_consultation.php">Dermatologist</a>
      <a href="patient_about.php">About</a>
    </div>
    <form method="GET" action="search.php" class="nav-search">
      <input type="text" name="search" placeholder="Search..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
      <button type="submit">Search</button>
      <a href="#" class="profile-icon"><i class="fa fa-user"></i></a>
    </form>
  </header>

  <!-- Main Content -->
  <main class="main-content">
    <h1>Our Services</h1>
    <div class="service-grid">
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <div class="service-card">
            <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" class="service-img">
            <div class="service-content">
              <h2 class="service-title"><?php echo htmlspecialchars($row['title']); ?></h2>
              <p class="service-price">₱<?php echo number_format($row['price'], 2); ?> per session</p>
              <a href="patient_viewservice.php?id=<?php echo $row['serviceID']; ?>" class="book-now">View Details</a>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>No services available at the moment.</p>
      <?php endif; ?>
    </div>
  </main>

    <!-- Footer -->
  <footer>
    <h3>About</h3>
    <div class="contact-info">
      <p>📍 J. Hernandez Avenue, Corner Arana St., Sta. Cruz, Naga City, Philippines</p>
      <p>📞 0938 568 0068</p>
      <p>📧 uemurajomi@gmail.com</p>
    </div>
  </footer>

<!-- Profile Panel -->
<div id="profileDropdown" class="profile-dropdown">
  <div class="profile-info">
    <a href="Edit_profile.php"><div class="profile-avatar"><i class="fa fa-user"></i></div></a>
    <div class="profile-name"><?= htmlspecialchars($_SESSION['Username']) ?></div>
  </div>
  <a href="patient_history.php" class="logout-link">History</a>
  <a href="logout.php" class="logout-link">Logout</a>
</div>


<script>
  const profileIcon = document.querySelector('.profile-icon');
  const dropdown = document.getElementById('profileDropdown');

  profileIcon.addEventListener('click', function (e) {
    e.preventDefault();
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
  });

  window.addEventListener('click', function (e) {
    if (!profileIcon.contains(e.target) && !dropdown.contains(e.target)) {
      dropdown.style.display = 'none';
    }
  });
</script>

</body>
</html>
