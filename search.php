<?php
// search_services.php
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

$searchTerm = $_GET['search'] ?? '';

$sql = "SELECT * FROM services WHERE title LIKE ?";
$stmt = $conn->prepare($sql);
$searchTermWildcard = "%$searchTerm%";
$stmt->bind_param("s", $searchTermWildcard);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Search Results</title>
  <link rel="stylesheet" href="navbar_style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>

    .search-result-container {
      max-width: 1000px;
      margin: 40px auto;
      padding: 20px;
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .service-card {
      display: flex;
      align-items: flex-start;
      gap: 20px;
      margin-bottom: 30px;
    }

    .service-card img {
      width: 300px;
      height: auto;
      border-radius: 12px;
      object-fit: cover;
    }

    .service-details h3 {
      margin-top: 0;
      font-size: 24px;
      color: #333;
    }

    .service-details ul {
      padding-left: 20px;
      margin: 10px 0;
    }

    .service-details ul li {
      margin-bottom: 5px;
    }

    .price-tag {
      font-weight: bold;
      color: #2e7d32;
      margin-top: 10px;
    }

    .back-btn {
      margin-top: 30px;
      padding: 10px 20px;
      background: #2e3d29;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
    }

    .back-btn:hover {
      background: #435c3c;
    }
  </style>
</head>
<body>

  <!-- Navigation -->
  <header class="navbar">
    <div class="logo">JSkin</div>
    <div class="nav-center">
      <a href="patient_dashboard.php">Home</a>
      <a href="services.php">Services</a>
      <a href="video_consultation.php">Dermatologist</a>
      <a href="patient_about.php">About</a>
    </div>
    <form method="GET" action="search.php" class="nav-search">
      <input type="text" name="search" placeholder="Search..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
      <button type="submit">Search</button>
      <a href="#" class="profile-icon"><i class="fa fa-user"></i></a>
    </form>
  </header>

<div class="search-result-container" style="width: 100%;">
  <h2 style="margin-bottom: 30px; padding-left: 40px;">Search Results for: <em><?= htmlspecialchars($searchTerm) ?></em></h2>

  <?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="service-card" style="padding: 20px 40px;">
        <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
        <div class="service-details" style="flex: 1;">
          <h3><?= htmlspecialchars($row['title']) ?></h3>
          <h4>Benefits</h4>
          <ul>
            <?php
              $benefits = explode("-", $row['benefits']);
              foreach ($benefits as $b) {
                if (trim($b)) echo "<li>" . htmlspecialchars(trim($b)) . "</li>";
              }
            ?>
          </ul>
          <div class="price-tag">Price: ₱<?= number_format($row['price'], 2) ?></div>
          <a href="view_service.php?id=<?= $row['id'] ?>" class="back-btn" style="margin-top: 16px;">View</a>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p style="padding-left: 40px;">No services found matching your search.</p>
  <?php endif; ?>
</div>

<!-- Profile Dropdown -->
<div id="profileDropdown" class="profile-dropdown">
  <div class="profile-info">
    <div class="profile-avatar"><i class="fa fa-user"></i></div>
    <div class="profile-name"><?= htmlspecialchars($_SESSION['Username']) ?></div>
  </div>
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
