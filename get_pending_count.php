<?php
function getPendingAppointmentsCount($conn) {
    $sql = "SELECT COUNT(*) as count FROM appointments WHERE status = 'pending'";
    $result = $conn->query($sql);
    
    if ($result && $row = $result->fetch_assoc()) {
        return $row['count'];
    }
    
    return 0;
}

// If called directly via AJAX
if (isset($_GET['ajax'])) {
    include 'connect.php';
    header('Content-Type: application/json');
    echo json_encode(['count' => getPendingAppointmentsCount($conn)]);
    $conn->close();
    exit;
}
?>

