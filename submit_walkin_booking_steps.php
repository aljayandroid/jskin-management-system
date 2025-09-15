<?php
include 'connect.php';
session_start();

// Get data from form
$serviceID = $_POST['serviceID'] ?? 0;
$name = $_POST['name'] ?? '';
$age = $_POST['age'] ?? '';
$dob = $_POST['dob'] ?? '';
$gender = $_POST['gender'] ?? '';
$address = $_POST['address'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$emergency = $_POST['emergency'] ?? '';

$existing_conditions = $_POST['existing_conditions'] ?? '';
$medications = $_POST['medications'] ?? '';
$allergies = $_POST['allergies'] ?? '';
$previous_conditions = $_POST['previous_conditions'] ?? '';
$skin_cancer_history = $_POST['skin_cancer_history'] ?? '';
$pregnancy_status = $_POST['pregnancy_status'] ?? '';

$appointment_date = $_POST['appointment_date'] ?? '';
$appointment_time = $_POST['appointment_time'] ?? '';

// Basic validation
if (empty($name) || empty($phone) || empty($dob) || empty($appointment_date) || empty($appointment_time) || $serviceID <= 0) {
    die("Please complete all required fields.");
}

// Start transaction
$conn->begin_transaction();

try {
    // For walk-in patients, we use a placeholder userID of 0
    $walkinUserID = 0;

    // Insert form data
    $sql = "INSERT INTO forms 
        (userID, name, age, dob, gender, address, phone, email, emergency_contact,
         medical_conditions, current_medications, allergies, skin_history, family_skin_cancer, pregnancy_status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isissssssssssss",
        $walkinUserID, $name, $age, $dob, $gender, $address, $phone, $email, $emergency,
        $existing_conditions, $medications, $allergies, $previous_conditions, $skin_cancer_history, $pregnancy_status
    );

    if (!$stmt->execute()) {
        throw new Exception("Error saving form data: " . $stmt->error);
    }

    $formID = $conn->insert_id;

    // Insert appointment with approved status for walk-in
    $sql_appointment = "INSERT INTO appointments (formID, userID, serviceID, appointment_date, appointment_time, status) 
                       VALUES (?, ?, ?, ?, ?, 'approved')";
    
    $stmt_appointment = $conn->prepare($sql_appointment);
    $stmt_appointment->bind_param("iiiss", 
        $formID, $walkinUserID, $serviceID, $appointment_date, $appointment_time
    );

    if (!$stmt_appointment->execute()) {
        throw new Exception("Error creating appointment: " . $stmt_appointment->error);
    }

    // Commit transaction
    $conn->commit();
    
    // Return success response
    echo json_encode(['success' => true, 'message' => 'Walk-in patient successfully added']);
    
} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>

