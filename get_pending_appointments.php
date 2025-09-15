<?php
include 'connect.php';

header('Content-Type: application/json');

$sql = "SELECT a.appointmentID, a.appointment_date, a.appointment_time, a.status,
               f.name as fullname, f.email, f.phone as contact,
               s.title as service_title
        FROM appointments a
        JOIN forms f ON a.formID = f.formID
        LEFT JOIN services s ON a.serviceID = s.serviceID
        WHERE a.status = 'pending'
        ORDER BY a.appointment_date, a.appointment_time";

$result = $conn->query($sql);

$appointments = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $appointments[] = [
            'appointmentID' => $row['appointmentID'],
            'fullname' => $row['fullname'],
            'email' => $row['email'],
            'contact' => $row['contact'],
            'appointment_date' => date('M j, Y', strtotime($row['appointment_date'])),
            'time' => date('g:i A', strtotime($row['appointment_time'])),
            'service' => $row['service_title'] ?? 'General Consultation',
            'status' => $row['status']
        ];
    }
}

echo json_encode($appointments);
$conn->close();
?>

