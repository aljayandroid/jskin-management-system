<?php include 'connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About JSkin Clinic</title>
  <link rel="stylesheet" href="navbar_style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>

    .section-title {
      text-align: center;
      font-size: 28px;
      font-weight: 600;
      color: #2d3e30;
      margin: 50px 0 20px;
    }

    .about-content {
      max-width: 900px;
      margin: auto;
      padding: 0 20px;
      font-size: 16px;
      line-height: 1.6;
      color: #444;
    }

    #map {
      height: 400px;
      width: 90%;
      max-width: 900px;
      margin: 40px auto;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    footer {
      background-color: #fff;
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
      <a href="services.php">Services</a>
      <a href="video_consultation.php">Dermatologist</a>
      <a href="#">About</a>
    </div>
    <form method="GET" action="search.php" class="nav-search">
      <input type="text" name="search" placeholder="Search..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
      <button type="submit">Search</button>
      <a href="#" class="profile-icon"><i class="fa fa-user"></i></a>
    </form>
  </header>

  <!-- About Section -->
  <h2 class="section-title">About JSkin Clinic</h2>
  <div class="about-content">
    <p>JSkin Dermatology Clinic is committed to providing high-quality skin care treatments to help our clients look and feel their best. Our team of professional dermatologists and staff offers a wide range of services, including facial treatments, acne management, laser therapy, and more.</p>
    <p>We are located in the heart of Naga City and provide a clean, relaxing environment with the latest skin care technology. Your skin health is our priority.</p>
  </div>

<!-- Map Section -->
<h2 class="section-title">Visit Our Clinic</h2>
<div id="map" style="height:auto; width:90%; max-width:900px; margin:40px auto; border-radius:12px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
  <iframe 
    src="https://www.google.com/maps/embed?pb=!4v1755238033469!6m8!1m7!1sZOtxn28wcCo_IrTWegnX1A!2m2!1d13.62563072543734!2d123.18451757931!3f343.6604565012624!4f5.701944541972225!5f0.7820865974627469" 
    width="100%" 
    height="450" 
    style="border:0;" 
    allowfullscreen="" 
    loading="lazy" 
    referrerpolicy="no-referrer-when-downgrade">
  </iframe>
</div>


  <!-- Footer -->
  <footer>
    <h3>Contact Us</h3>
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


</body>
</html>
