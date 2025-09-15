<?php
// delete_service.php
include 'connect.php';

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid service ID.");
}

$serviceID = intval($_GET['id']);

// Get service data (to delete the image later)
$sql = "SELECT image FROM services WHERE serviceID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $serviceID);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Service not found.");
}

$service = $result->fetch_assoc();
$imagePath = 'uploads/' . $service['image'];

// Delete the service from DB
$deleteSql = "DELETE FROM services WHERE serviceID = ?";
$deleteStmt = $conn->prepare($deleteSql);
$deleteStmt->bind_param("i", $serviceID);

if ($deleteStmt->execute()) {
    // Remove image file if it exists
    if (file_exists($imagePath) && !is_dir($imagePath)) {
        unlink($imagePath);
    }

    // Redirect back to services page
    header("Location: admin_viewservices.php?msg=deleted");
    exit();
} else {
    echo "Error deleting service: " . $conn->error;
}

$stmt->close();
$deleteStmt->close();
$conn->close();
