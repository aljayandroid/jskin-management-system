<?php
include 'connect.php';

header('Content-Type: application/json');

$date = $_GET['date'] ?? '';

if (empty($date)) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT a.appointmentID, a.appointment_time, a.status, a.notes,
               f.name as fullname, f.email, f.phone as contact,
               s.title as service_title
        FROM appointments a
        JOIN forms f ON a.formID = f.formID
        LEFT JOIN services s ON a.serviceID = s.serviceID
        WHERE a.appointment_date = ? AND a.status != 'cancelled'
        ORDER BY a.appointment_time";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $date);
$stmt->execute();
$result = $stmt->get_result();

$appointments = [];

while ($row = $result->fetch_assoc()) {
    $appointments[] = [
        'appointmentID' => $row['appointmentID'],
        'fullname' => $row['fullname'],
        'email' => $row['email'],
        'contact' => $row['contact'],
        'time' => date('g:i A', strtotime($row['appointment_time'])),
        'service' => $row['service_title'] ?? 'General Consultation',
        'status' => $row['status'],
        'notes' => $row['notes']
    ];
}

echo json_encode($appointments);
$stmt->close();
$conn->close();
?>

