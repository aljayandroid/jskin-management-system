<?php
include 'connect.php';

header('Content-Type: application/json');

$sql = "SELECT a.appointmentID, a.appointment_date, a.appointment_time, a.status, 
               f.name as patient_name, s.title as service_title
        FROM appointments a
        JOIN forms f ON a.formID = f.formID
        LEFT JOIN services s ON a.serviceID = s.serviceID
        WHERE a.status != 'cancelled'";

$result = $conn->query($sql);

$events = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $events[] = [
            'id' => $row['appointmentID'],
            'title' => $row['patient_name'] . ' - ' . ($row['service_title'] ?? 'General'),
            'start' => $row['appointment_date'] . 'T' . $row['appointment_time'],
            'backgroundColor' => $row['status'] === 'approved' ? '#48bb78' : ($row['status'] === 'pending' ? '#ed8936' : '#f56565'),
            'borderColor' => $row['status'] === 'approved' ? '#38a169' : ($row['status'] === 'pending' ? '#dd6b20' : '#e53e3e'),
            'extendedProps' => [
                'patient' => $row['patient_name'],
                'service' => $row['service_title'],
                'status' => $row['status']
            ]
        ];
    }
}

echo json_encode($events);
$conn->close();
?>

