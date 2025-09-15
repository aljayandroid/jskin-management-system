<?php
include 'connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = $_POST['id'] ?? null;
    $appointment_id = $_POST['appointment_id'] ?? null;
    $form_id = $_POST['form_id'] ?? null;
    
    // Personal Information
    $name = trim($_POST['name'] ?? '');
    $age = $_POST['age'] ?? null;
    $dob = $_POST['dob'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $emergency = trim($_POST['emergency'] ?? '');
    
    // Medical History
    $existing_conditions = $_POST['existing_conditions'] ?? '';
    $medications = $_POST['medications'] ?? '';
    $allergies = $_POST['allergies'] ?? '';
    $previous_conditions = $_POST['previous_conditions'] ?? '';
    $skin_cancer_history = $_POST['skin_cancer_history'] ?? '';
    $pregnancy_status = $_POST['pregnancy_status'] ?? '';
    
    // Appointment
    $selected_date = $_POST['selected_date'] ?? '';
    $selected_time = $_POST['selected_time'] ?? '';

    // Validate required patient info
    if (
        empty($name) || empty($email) || empty($age) || 
        empty($dob) || empty($gender) || empty($address) || 
        empty($phone) || empty($emergency)
    ) {
        echo "<script>
            alert('Please fill in all required personal information fields.'); 
            window.history.back();
        </script>";
        exit;
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>
            alert('Please enter a valid email address.'); 
            window.history.back();
        </script>";
        exit;
    }

    // Validate phone number (basic validation)
    if (!preg_match('/^[0-9]{10,15}$/', $phone)) {
        echo "<script>
            alert('Please enter a valid phone number (10-15 digits).'); 
            window.history.back();
        </script>";
        exit;
    }

    // Validate age
    if ($age < 1 || $age > 120) {
        echo "<script>
            alert('Please enter a valid age between 1 and 120.'); 
            window.history.back();
        </script>";
        exit;
    }

    // If appointment is being updated/added, require both date and time
    if (($appointment_id || $form_id) && (empty($selected_date) || empty($selected_time))) {
        echo "<script>
            alert('Please select both date and time for the appointment.'); 
            window.history.back();
        </script>";
        exit;
    }

    // Validate appointment date (must be in the future)
    if (!empty($selected_date)) {
        $appointment_date = new DateTime($selected_date);
        $today = new DateTime();
        $today->setTime(0, 0, 0);
        
        if ($appointment_date < $today) {
            echo "<script>
                alert('Appointment date must be today or in the future.'); 
                window.history.back();
            </script>";
            exit;
        }
    }

    $conn->begin_transaction();

    try {
        // 1. Update patient basic info in users table
        // 1. Check if patient exists
        $stmt_check = $conn->prepare("SELECT userID FROM users WHERE userID = ?");
        $stmt_check->bind_param("i", $patient_id);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        if ($result_check->num_rows === 0) {
            throw new Exception("Patient with ID $patient_id does not exist.");
        }
        $stmt_check->close();

        // 2. Update patient basic info in users table
        $stmt_patient = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE userID = ?");
        if (!$stmt_patient) {
            throw new Exception("Failed to prepare user update statement: " . $conn->error);
        }
        $stmt_patient->bind_param("ssi", $name, $email, $patient_id);
        if (!$stmt_patient->execute()) {
            throw new Exception("Failed to update user: " . $stmt_patient->error);
        }
        $stmt_patient->close();

        // 2. Update or insert medical history in forms table
        if ($form_id) {
            // Update existing form
            $stmt_form = $conn->prepare("UPDATE forms 
                SET name = ?, age = ?, dob = ?, gender = ?, address = ?, phone = ?, email = ?, emergency_contact = ?, 
                    medical_conditions = ?, current_medications = ?, allergies = ?, skin_history = ?, 
                    family_skin_cancer = ?, pregnancy_status = ?
                WHERE formID = ?");
            if (!$stmt_form) {
                throw new Exception("Failed to prepare form update statement: " . $conn->error);
            }
            $stmt_form->bind_param(
                "sissssssssssssi",
                $name, $age, $dob, $gender, $address, $phone, $email, $emergency,
                $existing_conditions, $medications, $allergies, $previous_conditions,
                $skin_cancer_history, $pregnancy_status, $form_id
            );
        } else {
            // Insert new form
            $stmt_form = $conn->prepare("INSERT INTO forms 
                (userID, name, age, dob, gender, address, phone, email, emergency_contact, 
                 medical_conditions, current_medications, allergies, skin_history, family_skin_cancer, pregnancy_status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
            if (!$stmt_form) {
                throw new Exception("Failed to prepare form insert statement: " . $conn->error);
            }
            $stmt_form->bind_param(
                "issssssssssssss",
                $patient_id, $name, $age, $dob, $gender, $address, $phone, $email, $emergency,
                $existing_conditions, $medications, $allergies, $previous_conditions,
                $skin_cancer_history, $pregnancy_status
            );
        }
        
        if (!$stmt_form->execute()) {
            throw new Exception("Failed to save form: " . $stmt_form->error);
        }
        
        if (!$form_id) {
            $form_id = $conn->insert_id;
        }
        $stmt_form->close();

        // 3. Update or insert appointment
        if ($appointment_id && $selected_date && $selected_time) {
            // Update existing appointment
            $stmt_update_appointment = $conn->prepare("UPDATE appointments 
                SET appointment_date = ?, appointment_time = ?
                WHERE appointmentID = ?");
            if (!$stmt_update_appointment) {
                throw new Exception("Failed to prepare appointment update statement: " . $conn->error);
            }
            $stmt_update_appointment->bind_param("ssi", $selected_date, $selected_time, $appointment_id);
            if (!$stmt_update_appointment->execute()) {
                throw new Exception("Failed to update appointment: " . $stmt_update_appointment->error);
            }
            $stmt_update_appointment->close();
        } elseif (!$appointment_id && $selected_date && $selected_time && $form_id) {
            // Insert new appointment (default serviceID = 1, adjust if needed)
            $default_service_id = 1;
            $stmt_insert_appointment = $conn->prepare("INSERT INTO appointments 
                (formID, userID, serviceID, appointment_date, appointment_time, status, created_at) 
                VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
            if (!$stmt_insert_appointment) {
                throw new Exception("Failed to prepare appointment insert statement: " . $conn->error);
            }
            $stmt_insert_appointment->bind_param("iiiss", $form_id, $patient_id, $default_service_id, $selected_date, $selected_time);
            if (!$stmt_insert_appointment->execute()) 
                throw new Exception("Failed to create appointment: " . $stmt_insert_appointment->error);
            }
            $stmt_insert_appointment->close();
        }

        $conn->commit();
        
        // Success message with better styling
        echo "<!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Update Successful</title>
            <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap' rel='stylesheet'>
            <link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css' rel='stylesheet'>
            <style>
                body {
                    font-family: 'Poppins', sans-serif;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    min-height: 100vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0;
                    padding: 20px;
                }
                .success-container {
                    background: white;
                    padding: 40px;
                    border-radius: 20px;
                    box-shadow: 0 25px 80px rgba(0,0,0,0.15);
                    text-align: center;
                    max-width: 500px;
                    width: 100%;
                }
                .success-icon {
                    font-size: 4rem;
                    color: #28a745;
                    margin-bottom: 20px;
                }
                .success-title {
                    font-size: 1.8rem;
                    font-weight: 700;
                    color: #2d3e30;
                    margin-bottom: 15px;
                }
                .success-message {
                    font-size: 1.1rem;
                    color: #6c757d;
                    margin-bottom: 30px;
                    line-height: 1.6;
                }
                .btn {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                    padding: 15px 30px;
                    border: none;
                    border-radius: 12px;
                    font-size: 1.1rem;
                    font-weight: 600;
                    cursor: pointer;
                    text-decoration: none;
                    display: inline-flex;
                    align-items: center;
                    gap: 10px;
                    transition: all 0.3s ease;
                    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
                }
                .btn:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
                }
            </style>
        </head>
        <body>
            <div class='success-container'>
                <div class='success-icon'>
                    <i class='fas fa-check-circle'></i>
                </div>
                <h1 class='success-title'>Update Successful!</h1>
                <p class='success-message'>
                    Patient information, medical history, and appointment details have been updated successfully.
                </p>
                <a href='patient_dashboard.php' class='btn'>
                    <i class='fas fa-arrow-left'></i>
                    Return to Dashboard
                </a>
            </div>
            <script>
                // Auto redirect after 3 seconds
                setTimeout(function() {
                    window.location.href = 'patient_dashboard.php';
                }, 3000);
            </script>
        </body>
        </html>";

    } catch (Exception $e) {
        $conn->rollback();
        
        // Error message with better styling
        echo "<!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Update Error</title>
            <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap' rel='stylesheet'>
            <link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css' rel='stylesheet'>
            <style>
                body {
                    font-family: 'Poppins', sans-serif;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    min-height: 100vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0;
                    padding: 20px;
                }
                .error-container {
                    background: white;
                    padding: 40px;
                    border-radius: 20px;
                    box-shadow: 0 25px 80px rgba(0,0,0,0.15);
                    text-align: center;
                    max-width: 500px;
                    width: 100%;
                }
                .error-icon {
                    font-size: 4rem;
                    color: #dc3545;
                    margin-bottom: 20px;
                }
                .error-title {
                    font-size: 1.8rem;
                    font-weight: 700;
                    color: #2d3e30;
                    margin-bottom: 15px;
                }
                .error-message {
                    font-size: 1.1rem;
                    color: #6c757d;
                    margin-bottom: 30px;
                    line-height: 1.6;
                }
                .btn {
                    background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
                    color: white;
                    padding: 15px 30px;
                    border: none;
                    border-radius: 12px;
                    font-size: 1.1rem;
                    font-weight: 600;
                    cursor: pointer;
                    text-decoration: none;
                    display: inline-flex;
                    align-items: center;
                    gap: 10px;
                    transition: all 0.3s ease;
                    box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
                }
                .btn:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 8px 25px rgba(108, 117, 125, 0.4);
                }
            </style>
        </head>
        <body>
            <div class='error-container'>
                <div class='error-icon'>
                    <i class='fas fa-exclamation-triangle'></i>
                </div>
                <h1 class='error-title'>Update Failed</h1>
                <p class='error-message'>
                    An error occurred while updating the information: " . htmlspecialchars($e->getMessage()) . "
                </p>
                <button onclick='window.history.back()' class='btn'>
                    <i class='fas fa-arrow-left'></i>
                    Go Back
                </button>
            </div>
        </body>
        </html>";
    }
} else {
    // Invalid request method
    echo "<script>
        alert('Invalid request method.'); 
        window.location.href = 'patient_dashboard.php';
    </script>";
}

$conn->close();
?>