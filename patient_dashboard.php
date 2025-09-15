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
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>JSkin Dermatology Clinic</title>
  <link rel="stylesheet" href="navbar_style.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    
    /* SERVICES */
    .section-title {
      text-align: center;
      font-size: 28px;
      font-weight: 600;
      color: #2d3e30;
      margin-top: 50px;
      margin-bottom: 20px;
    }

    .services {
      padding: 60px;
      background-color: #fff;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
    }
    
    .service {
      background-color: #fffdfb;
      border-radius: 12px;
      padding: 16px;
      text-align: center;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
      transition: 0.3s ease;
    }
    
    .service:hover {
      transform: translateY(-5px);
    }
    
    .service img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 12px;
    }

    .service p {
      font-size: 16px;
      font-weight: 600;
      color: #333;
    }

    .view-more {
      text-align: center;
      margin: 30px 0;
    }

    .btn {
      background-color: #2d3e30;
      color: white;
      padding: 12px 22px;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      font-weight: 500;
      transition: 0.3s;
    }

    .btn:hover {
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
      <a href="#">Home</a>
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

  <!-- Services Section -->
  <h2 class="section-title">Our Services</h2>
  <section class="services">
    <?php
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $sql = "SELECT * FROM services";
    if (!empty($search)) {
      $searchEscaped = $conn->real_escape_string($search);
      $sql .= " WHERE title LIKE '%$searchEscaped%'";
    }
    $result = $conn->query($sql);

    if ($result->num_rows > 0):
      while ($row = $result->fetch_assoc()):
        $title = htmlspecialchars($row['title']);
        $image = htmlspecialchars($row['image']);
    ?>
 <a href="patient_viewservice.php?id=<?= $row['serviceID'] ?>" style="text-decoration: none;">
  <div class="service">
    <img src="uploads/<?= $image ?>" alt="<?= $title ?>">
    <p><?= $title ?></p>
  </div>
</a>

    <?php endwhile; else: ?>
      <p>No services found.</p>
    <?php endif; ?>
  </section>

  <div class="view-more">
    <a href="services.php"><button class="btn">View More</button></a>
  </div>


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
