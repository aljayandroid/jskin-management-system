<?php
include 'connect.php';
include 'get_pending_count.php';

$pendingCount = getPendingAppointmentsCount($conn);

$successMessage = "";
$selectedServiceID = $_GET['id'] ?? null;

// Load selected service
if ($selectedServiceID) {
    $query = "SELECT * FROM services WHERE serviceID = $selectedServiceID";
    $result = $conn->query($query);
    $service = $result->fetch_assoc();
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $title = $_POST['title'];
    $benefits = $_POST['benefits'];
    $price = $_POST['price'];
    $image = $_POST['existing_image'];

    if (!empty($_FILES['image']['name'])) {
        $image = basename($_FILES["image"]["name"]);
        $target = "uploads/" . $image;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target);
    }

    $update = "UPDATE services SET 
                title='$title',
                benefits='$benefits',
                price='$price',
                image='$image' 
                WHERE serviceID=$selectedServiceID";
    if ($conn->query($update)) {
        $successMessage = "Service updated successfully!";
        $query = "SELECT * FROM services WHERE serviceID = $selectedServiceID";
        $result = $conn->query($query);
        $service = $result->fetch_assoc();
    } else {
        echo "Error: " . $conn->error;
    }
}

// Fetch all services
$services = $conn->query("SELECT * FROM services ORDER BY title ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>jskin-admin</title>
  <link rel="stylesheet" href="admin_style.css" />
  <style>
    .content {
      display: flex;
      flex-direction: row;
      gap: 32px;
    }

    .edit-area {
      flex: 1;
    }

    .right-panel {
      flex: 1;
      max-width: 500px;
    }

    .edit-wrapper {
      background: #fff;
      padding: 32px;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }

    .edit-wrapper h2 {
      margin-top: 0;
    }

    .edit-wrapper img {
      width: 100%;
      max-width: 250px;
      border-radius: 10px;
      margin-bottom: 12px;
    }

    .edit-wrapper input,
    .edit-wrapper textarea,
    .edit-wrapper input[type="file"] {
      width: 100%;
      margin-top: 6px;
      margin-bottom: 16px;
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
    }

    .edit-wrapper button {
      padding: 10px 20px;
      background-color: #9b793f;
      border: none;
      color: #fff;
      border-radius: 8px;
      cursor: pointer;
    }

    .edit-wrapper .cancel {
      background: #ffff;
      color: #000;
      margin-left: 10px;
    }

    .success-alert {
      background: #d4edda;
      padding: 12px;
      border-radius: 8px;
      color: #155724;
      margin-bottom: 20px;
      border: 1px solid #c3e6cb;
    }

    .services-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
      margin-top: 16px;
    }

    .service-card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      overflow: hidden;
      text-align: center;
      cursor: pointer;
      transition: transform 0.2s;
    }

    .service-card:hover {
      transform: translateY(-3px);
    }

    .service-card img {
      width: 100%;
      height: 120px;
      object-fit: cover;
    }

    .service-card h4 {
      margin: 12px 0;
      font-size: 16px;
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Sidebar -->
        <aside class="sidebar">
            <h2>JSkin Admin</h2> 
            <nav>
                <a href="admin.php">Users</a>
                <a href="admin_appoinment.php" class="nav-with-badge">
                    Appointments
                    <?php if ($pendingCount > 0): ?>
                        <span class="notification-badge"><?php echo $pendingCount; ?></span>
                    <?php endif; ?>
                </a>
                <a href="admin_viewservices.php" class="active">Services</a>
                <a href="admin_walkin.php">Walk-in</a>
                <a href="logout.php">Logout</a>
            </nav>
        </aside>

    <!-- Main Content -->
    <div class="content">
      <!-- Edit Form -->
      <div class="edit-area">
        <header>
          <h1>Edit Services</h1>
        </header>

        <?php if ($successMessage): ?>
          <div class="success-alert"><?= $successMessage ?></div>
        <?php endif; ?>

        <?php if (isset($service)): ?>
          <div class="edit-wrapper">
            <form method="POST" enctype="multipart/form-data">
              <h2><?= htmlspecialchars($service['title']) ?></h2>
              <img src="uploads/<?= htmlspecialchars($service['image']) ?>" alt="Service Image" />
              <input type="hidden" name="existing_image" value="<?= htmlspecialchars($service['image']) ?>">

              <label>Title</label>
              <input type="text" name="title" value="<?= htmlspecialchars($service['title']) ?>" required>

              <label>Benefits</label>
              <textarea name="benefits" rows="5" required><?= htmlspecialchars($service['benefits']) ?></textarea>

              <label>Price (₱)</label>
              <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($service['price']) ?>" required>

              <label>Change Image</label>
              <input type="file" name="image">

              <button type="submit" name="update">Update</button>
              <a href="admin_viewservices.php" class="cancel">Cancel</a>
            </form>
          </div>
        <?php else: ?>
          <p>Please select a service to edit.</p>
        <?php endif; ?>
      </div>

      <!-- Services Grid -->
      <div class="right-panel">
        <h2>All Services</h2>
        <div class="services-grid">
          <?php while ($s = $services->fetch_assoc()): ?>
            <div class="service-card" onclick="location.href='admin_editservices.php?id=<?= $s['serviceID'] ?>'">
              <img src="uploads/<?= htmlspecialchars($s['image']) ?>" alt="Service Image">
              <h4><?= htmlspecialchars($s['title']) ?></h4>
            </div>
          <?php endwhile; ?>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
