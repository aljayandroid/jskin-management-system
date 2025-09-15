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

if (!isset($_GET['id'])) {
  echo "Service ID not provided.";
  exit;
}

$serviceID = intval($_GET['id']);
$sql = "SELECT * FROM services WHERE serviceID = $serviceID";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
  echo "Service not found.";
  exit;
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>View Service | JSkin</title>
  <link rel="stylesheet" href="navbar_style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>

/*content*/

.container {
  width: 100%;
  max-width: none;
  margin: 40px auto;
  padding: 40px 20px;
  background-color: #fff;
  border-radius: 16px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.08);
  display: flex;
  flex-wrap: wrap;
  gap: 40px;
}


    .image-section {
      flex: 1;
      min-width: 300px;
    }

    .image-section img {
      width: 100%;
      border-radius: 12px;
      object-fit: cover;
      height: auto;
    }

    .details-section {
      flex: 2;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .details-section h2 {
      font-size: 28px;
      color: #333;
      margin-bottom: 10px;
    }

    .details-section .price {
      font-size: 20px;
      font-weight: 600;
      color: #9b793f;
      margin-bottom: 16px;
    }

    .details-section .benefits {
      font-size: 16px;
      line-height: 1.6;
      color: #555;
      margin-bottom: 24px;
      white-space: pre-line;
    }

    /*button*/

.book-button {
  display: flex;
  justify-content: flex-end;
  margin-top: 20px;
}

.book-btn {
  background-color: #2d3e30;
  color: white;
  padding: 8px 14px;
  border-radius: 8px;
  border: none;
  cursor: pointer;
  font-weight: 500;
  text-decoration: none;
  transition: background-color 0.3s;
}

.book-btn:hover {
  background-color: #3d5a45;
}

.suggestions {
  width: 100%;
  margin: 60px auto;
  padding: 0 20px;
}

.suggestions h3 {
  font-size: 24px;
  color: #333;
  margin-bottom: 20px;
}

.suggestion-card {
  flex: 1 1 300px;
  background: #f9f9f9;
  border-radius: 12px;
  padding: 16px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}
.suggestion-card img {
  width: 100%;
  height: 180px;
  object-fit: cover;
  border-radius: 8px;
  margin-bottom: 12px;
}
.suggestion-card h4 {
  font-size: 18px;
  margin: 0 0 8px;
  color: #222;
}
.suggestion-card p {
  color: #9b793f;
  margin: 0 0 12px;
}
.suggestion-card a {
  background: #2d3e30;
  color: white;
  padding: 8px 12px;
  border-radius: 8px;
  text-decoration: none;
  display: inline-block;
  transition: background-color 0.3s;
}
.suggestion-card a:hover {
  background-color: #3d5a45;
}


@media (max-width: 480px) {
  .nav-search input[type="text"] {
    width: 100%;
  }

  .nav-search {
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
  }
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
      <a href="#">Dermatologist</a>
      <a href="#">About</a>
    </div>
    <form method="GET" action="search.php" class="nav-search">
      <input type="text" name="search" placeholder="Search..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
      <button type="submit">Search</button>
      <a href="#" class="profile-icon"><i class="fa fa-user"></i></a>
    </form>
  </header>

  <div class="container">
    <div class="image-section">
      <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
    </div>

    <div class="details-section">
      <h2><?php echo htmlspecialchars($row['title']); ?></h2>
      <div class="price">₱<?php echo number_format($row['price'], 2); ?> per session</div>
<div class="benefits">
    
  <strong>Benefits:</strong>
  <ul>
    <?php
      $benefits = explode("\n", $row['benefits']);
      foreach ($benefits as $benefit) {
        $clean = trim($benefit);
        if ($clean !== '') {
          echo "<li>" . htmlspecialchars($clean) . "</li>";
        }
      }
    ?>
  </ul>
</div>

<div class="book-button">
  <a href="booking.php?serviceID=<?php echo $row['serviceID']; ?>" class="book-btn">Book This Service</a>
</div>

    </div>
  </div>

<div class="suggestions">
  <h3>You May Also Like</h3>
  <div style="display: flex; gap: 20px; flex-wrap: wrap;">
    <?php
      $suggestSQL = "SELECT * FROM services WHERE serviceID != $serviceID ORDER BY RAND() LIMIT 3";
      $suggestResult = $conn->query($suggestSQL);
      while ($sugg = $suggestResult->fetch_assoc()) {
        echo '
        <div class="suggestion-card">
          <img src="uploads/' . htmlspecialchars($sugg['image']) . '" alt="' . htmlspecialchars($sugg['title']) . '">
          <h4>' . htmlspecialchars($sugg['title']) . '</h4>
          <p>₱' . number_format($sugg['price'], 2) . '</p>
          <a href="patient_viewservice.php?id=' . $sugg['serviceID'] . '">View Service</a>
        </div>';
      }
    ?>
  </div>
</div>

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
