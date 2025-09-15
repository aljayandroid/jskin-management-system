<?php
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST['title'];
    $benefits = $_POST['benefits'];
    $price = $_POST['price'];
    $imageName = '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $imageTmp = $_FILES['image']['tmp_name'];
        $imageName = basename($_FILES['image']['name']);
        $targetDir = "uploads/";

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        move_uploaded_file($imageTmp, $targetDir . $imageName);
    }

    $stmt = $conn->prepare("INSERT INTO services (title, benefits, price, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $title, $benefits, $price, $imageName);

    if ($stmt->execute()) {
        echo "<script>alert('Service added successfully'); window.location.href='admin_viewservices.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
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
        <aside class="sidebar">
            <h2>JSkin Admin</h2> 
            <nav>
                <a href="admin.php">Users</a>
                <a href="admin_appoinment.php">Appointments</a>
                <a href="admin_viewservices.php" class="active">Services</a>
                <a href="logout.php">Logout</a>
            </nav>
        </aside>

        <div class="content">
            <header>
                <h1>Add Services</h1>
            </header>

           <section>
                <form action="" class="service-form" method="post" enctype="multipart/form-data">

                    <label for="title">Service Title:</label>
                    <input type="text" id="title" name="title" required>

                    <label for="benefits">Benefits:</label>
                    <textarea id="benefits" name="benefits" rows="6" placeholder="Use bullet points or line breaks" required></textarea>

                    <label for="price">Price (₱):</label>
                    <input type="number" id="price" name="price" step="0.01" required>

                    <label for="image">Upload Image:</label>
                    <input type="file" id="image" name="image" accept="image/*" required>

                    <button type="submit">Save Service</button>
                </form>
            </section>
        </div>
    </div>
</body>
</html>
