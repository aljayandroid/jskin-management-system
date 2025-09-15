<?php
session_start();
include 'connect.php';
include 'get_pending_count.php';

$pendingCount = getPendingAppointmentsCount($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>jskin-admin</title>
    <link rel="stylesheet" href="admin_style.css">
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

        <div class="content">
            <header>
                <h1>Services</h1>
            </header>

<?php
$sql = "SELECT * FROM services";
$result = $conn->query($sql);
?>

<section>
    <div class="services-grid">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '
<div class="service-card">
    <div class="image-container">
        <img src="uploads/' . htmlspecialchars($row['image']) . '" alt="Service Image">
        <button 
          class="view-btn" 
          data-id="' . $row['serviceID'] . '" 
          data-title="' . htmlspecialchars($row['title']) . '"
          data-image="uploads/' . htmlspecialchars($row['image']) . '"
          data-benefits="' . htmlspecialchars($row['benefits']) . '"
          data-price="' . htmlspecialchars($row['price']) . '"
        >View</button>

    </div>
    <h3>' . htmlspecialchars($row['title']) . '</h3>
    <div class="actions">
        <a href="admin_editservices.php?id=' . $row['serviceID'] . '" class="edit">Edit</a>
        <a href="delete_service.php?id=' . $row['serviceID'] . '" class="delete" onclick="return confirm(\'Delete this service?\')">Delete</a>
    </div>
</div>';

            }
        } else {
            echo "<p>No services found.</p>";
        }
        ?>

        <div class="service-card add-new">
            <a href="admin_addservices.php">+</a>
        </div>
    </div>
</section>

<!-- Modal -->
<div id="serviceModal" class="modal">
  <div class="modal-content">
    <span class="close-btn">&times;</span>
    <div class="modal-body">
      <div class="modal-image">
        <img id="modalImage" src="" alt="Service Image" />
        <p id="modalPrice" class="modal-price"></p>
      </div>
      <div class="modal-info">
        <h2 id="modalTitle"></h2>
        <div>
          <h3>Benefits</h3>
          <ul id="modalBenefits"></ul>
        </div>
      </div>
    </div>

    <!-- Buttons aligned to bottom right -->
    <div class="modal-actions">
      <a id="editLink" class="edit-btn">Edit</a>
      <a id="deleteLink" class="delete-btn" onclick="return confirm('Are you sure you want to delete this service?')">Delete</a>
    </div>
  </div>
</div>


<script>
  const modal = document.getElementById("serviceModal");
  const modalImage = document.getElementById("modalImage");
  const modalTitle = document.getElementById("modalTitle");
  const modalBenefits = document.getElementById("modalBenefits");
  const modalPrice = document.getElementById("modalPrice");
  const editLink = document.getElementById("editLink");
  const deleteLink = document.getElementById("deleteLink");
  const closeBtn = document.querySelector(".close-btn");

  // Handle all view buttons
  document.querySelectorAll(".view-btn").forEach(button => {
    button.addEventListener("click", () => {
      // Get data from button attributes
      const title = button.getAttribute("data-title");
      const image = button.getAttribute("data-image");
      const benefits = button.getAttribute("data-benefits");
      const price = button.getAttribute("data-price");
      const serviceId = button.getAttribute("data-id");

      // Fill modal content
      modalTitle.textContent = title;
      modalImage.src = image;
      modalPrice.innerHTML = "<strong>Price:</strong> ₱" + price;

      // Format benefits as bullet list
      const benefitList = benefits.split('\n').filter(b => b.trim() !== '');
      modalBenefits.innerHTML = '';
      benefitList.forEach(b => {
        const li = document.createElement('li');
        li.textContent = b.trim();
        modalBenefits.appendChild(li);
      });

      // Set edit/delete links
      editLink.href = "admin_editservices.php?id=" + serviceId;
      deleteLink.href = "delete_service.php?id=" + serviceId;

      // Show modal
      modal.style.display = "block";
    });
  });

  // Close modal with X button
  closeBtn.onclick = () => {
    modal.style.display = "none";
  };

  // Close modal when clicking outside
  window.onclick = event => {
    if (event.target === modal) {
      modal.style.display = "none";
    }
  };
</script>




        </div>
    </div>
</body>
</html>