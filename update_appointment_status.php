<?php
include 'connect.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointmentID = intval($_POST['appointmentID']);
    $status = $_POST['status'];
    
    // Validate status
    $allowed_statuses = ['pending', 'approved', 'rejected', 'completed', 'cancelled'];
    if (!in_array($status, $allowed_statuses)) {
        echo json_encode(['success' => false, 'message' => 'Invalid status']);
        exit;
    }
    
    $sql = "UPDATE appointments SET status = ? WHERE appointmentID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $appointmentID);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Appointment status updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    }
    
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>

