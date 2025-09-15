<?php
session_start();
include 'connect.php';

// Check if user is logged in
if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION['UserID'];

// Handle appointment cancellation
if (isset($_POST['cancel_appointment'])) {
    $appointmentID = $_POST['appointmentID'];
    
    // Update appointment status to cancelled
    $cancel_sql = "UPDATE appointments SET status = 'cancelled' WHERE appointmentID = ? AND userID = ? AND status = 'pending'";
    $cancel_stmt = $conn->prepare($cancel_sql);
    $cancel_stmt->bind_param("ii", $appointmentID, $userID);
    
    if ($cancel_stmt->execute()) {
        $success_message = "Appointment cancelled successfully.";
    } else {
        $error_message = "Error cancelling appointment.";
    }
    $cancel_stmt->close();
}

// Fetch all appointments for the logged-in user
$sql = "SELECT a.appointmentID, a.appointment_date, a.appointment_time, a.status, a.notes, a.created_at,
               s.title as service_title, s.price, s.benefits,
               f.name, f.phone, f.email, f.formID
        FROM appointments a
        LEFT JOIN services s ON a.serviceID = s.serviceID
        LEFT JOIN forms f ON a.formID = f.formID
        WHERE a.userID = ?
        ORDER BY a.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userID);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient History - JSkin Dermatology</title>
    <link rel="stylesheet" href="booking_style.css">
    <style>
        .history-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .history-header {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }
        
        .appointment-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 20px;
            padding: 20px;
            background: #f9f9f9;
            transition: box-shadow 0.3s ease;
        }
        
        .appointment-card:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .appointment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        
        .appointment-id {
            font-weight: bold;
            color: #34495e;
            font-size: 18px;
        }
        
        .status-badge {
            padding: 5px 15px;
            border-radius: 20px;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 12px;
        }
        
        .status-pending { background-color: #f39c12; }
        .status-approved { background-color: #27ae60; }
        .status-rejected { background-color: #e74c3c; }
        .status-completed { background-color: #3498db; }
        .status-cancelled { background-color: #95a5a6; }
        
        .appointment-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .detail-group {
            background: white;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #3498db;
        }
        
        .detail-label {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .detail-value {
            color: #34495e;
        }
        
        .appointment-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 15px;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }
        
        .btn-edit {
            background-color: #3498db;
            color: white;
        }
        
        .btn-edit:hover {
            background-color: #2980b9;
        }
        
        .btn-cancel {
            background-color: #e74c3c;
            color: white;
        }
        
        .btn-cancel:hover {
            background-color: #c0392b;
        }
        
        .btn-view {
            background-color: #95a5a6;
            color: white;
        }
        
        .btn-view:hover {
            background-color: #7f8c8d;
        }
        
        .no-appointments {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
            font-size: 18px;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 20px;
            background-color: #34495e;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        
        .back-btn:hover {
            background-color: #2c3e50;
        }
        
        @media (max-width: 768px) {
            .appointment-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .appointment-details {
                grid-template-columns: 1fr;
            }
            
            .appointment-actions {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="history-container">
        <a href="patient_dashboard.php" class="back-btn">← Back to Dashboard</a>
        
        <div class="history-header">
            <h1>My Appointment History</h1>
            <p>View and manage all your appointments</p>
        </div>

        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="appointment-card">
                    <div class="appointment-header">
                        <div class="appointment-id">
                            Appointment #<?php echo $row['appointmentID']; ?>
                        </div>
                        <div class="status-badge status-<?php echo $row['status']; ?>">
                            <?php echo $row['status']; ?>
                        </div>
                    </div>
                    
                    <div class="appointment-details">
                        <div class="detail-group">
                            <div class="detail-label">Service</div>
                            <div class="detail-value"><?php echo htmlspecialchars($row['service_title']); ?></div>
                        </div>
                        
                        <div class="detail-group">
                            <div class="detail-label">Patient Name</div>
                            <div class="detail-value"><?php echo htmlspecialchars($row['name']); ?></div>
                        </div>
                        
                        <div class="detail-group">
                            <div class="detail-label">Appointment Date</div>
                            <div class="detail-value"><?php echo date('F j, Y', strtotime($row['appointment_date'])); ?></div>
                        </div>
                        
                        <div class="detail-group">
                            <div class="detail-label">Appointment Time</div>
                            <div class="detail-value"><?php echo date('g:i A', strtotime($row['appointment_time'])); ?></div>
                        </div>
                        
                        <div class="detail-group">
                            <div class="detail-label">Price</div>
                            <div class="detail-value">₱<?php echo number_format($row['price'], 2); ?></div>
                        </div>
                        
                        <div class="detail-group">
                            <div class="detail-label">Contact</div>
                            <div class="detail-value">
                                <?php echo htmlspecialchars($row['phone']); ?><br>
                                <?php echo htmlspecialchars($row['email']); ?>
                            </div>
                        </div>
                        
                        <div class="detail-group">
                            <div class="detail-label">Booked On</div>
                            <div class="detail-value"><?php echo date('M j, Y g:i A', strtotime($row['created_at'])); ?></div>
                        </div>
                        
                        <?php if (!empty($row['notes'])): ?>
                        <div class="detail-group">
                            <div class="detail-label">Notes</div>
                            <div class="detail-value"><?php echo htmlspecialchars($row['notes']); ?></div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="appointment-actions">
                        <?php if ($row['status'] == 'pending'): ?>

                            <a href="edit_form.php?id=<?php echo $userID; ?>&form=<?php echo $row['formID']; ?>&appointment=<?php echo $row['appointmentID']; ?>" 
                               class="btn btn-edit">Edit Form</a>
                            
                            <form method="POST" style="display: inline;" 
                                  onsubmit="return confirm('Are you sure you want to cancel this appointment?');">
                                <input type="hidden" name="appointmentID" value="<?php echo $row['appointmentID']; ?>">
                                <button type="submit" name="cancel_appointment" class="btn btn-cancel">Cancel</button>
                            </form>
                        <?php else: ?>
                            <span class="btn btn-view">View Only</span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-appointments">
                <h3>No appointments found</h3>
                <p>You haven't made any appointments yet.</p>
                <a href="patient_viewservice.php" class="btn btn-edit">Book an Appointment</a>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 300);
            });
        }, 5000);
    </script>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>

