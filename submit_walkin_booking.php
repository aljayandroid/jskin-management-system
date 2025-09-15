<?php
include 'connect.php';
session_start();

// Admin authentication check (uncomment and implement as needed)
// if (!isset($_SESSION['admin_logged_in'])) {
//     die("Admin not logged in.");
// }

// Get data from form
$name = $_POST['name'];
$age = $_POST['age'];
$dob = $_POST['dob'];
$gender = $_POST['gender'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$emergency = $_POST['emergency'];

$medical_conditions   = $_POST['medical_conditions'] ?? '';
$current_medications  = $_POST['current_medications'] ?? '';
$allergies = $_POST['allergies'] ?? '';
$skin_history         = $_POST['skin_history'] ?? '';
$family_skin_cancer   = $_POST['family_skin_cancer'] ?? '';
$pregnancy_status = $_POST['pregnancy_status'] ?? '';

// Get appointment data
$serviceID = $_POST['serviceID'] ?? 0;
$appointment_date = $_POST['appointment_date'] ?? '';
$appointment_time = $_POST['appointment_time'] ?? '';

// Optional: basic validation
if (empty($name) || empty($phone) || empty($dob)) {
    die("Please complete all required fields.");
}

if (empty($appointment_date) || empty($appointment_time) || $serviceID <= 0) {
    die("Please select appointment date, time, and service.");
}

// Start transaction
$conn->begin_transaction();

try {
    // Insert form data
    // For walk-in patients, we can use a placeholder userID or create a new user if needed.
    // For simplicity, let's assume a default userID for walk-in or handle it as null/0 if your DB allows.
    // If your 'forms' table requires a valid userID, you might need to create a dummy user or adjust schema.
    $walkinUserID = 0; // Or a specific ID for walk-in patients if you have one

    $sql = "INSERT INTO forms 
        (userID, name, age, dob, gender, address, phone, email, emergency_contact,
         medical_conditions, current_medications, allergies, skin_history, family_skin_cancer, pregnancy_status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isissssssssssss",
        $walkinUserID, $name, $age, $dob, $gender, $address, $phone, $email, $emergency,
        $medical_conditions, $current_medications, $allergies, $skin_history, $family_skin_cancer, $pregnancy_status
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
    
    // Success response
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Walk-in Booking Successful</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </head>
    <body>
        <!-- Modal -->
        <div class="modal fade show" id="successModal" tabindex="-1" style="display:block; background-color: rgba(0,0,0,0.5);" aria-modal="true" role="dialog">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center p-4">
              <h4 class="mb-3 text-success">✅ Walk-in Appointment Booked Successfully!</h4>
              <p>The walk-in patient appointment has been successfully registered and approved.</p>
              <p>You will be redirected shortly...</p>
              <button class="btn btn-success" onclick="redirectNow()">Go Now</button>
            </div>
          </div>
        </div>

        <script>
            function redirectNow() {
                window.location.href = "admin_appoinment.php"; // Redirect to admin appointments page
            }
            // Auto redirect after 3 seconds
            setTimeout(redirectNow, 3000);
        </script>
    </body>
    </html>
    <?php
    
} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    die("Error processing walk-in booking: " . $e->getMessage());
}

$conn->close();
?>


