<?php
session_start();
include 'connect.php';
include 'get_pending_count.php';

$pendingCount = getPendingAppointmentsCount($conn);

// Check if admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Get user ID from URL
$userID = isset($_GET['userID']) ? intval($_GET['userID']) : 0;

if ($userID === 0) {
    header("Location: admin.php");
    exit();
}

// Fetch user details
$userQuery = "SELECT * FROM users WHERE userID = ?";
$stmt = $conn->prepare($userQuery);
$stmt->bind_param("i", $userID);
$stmt->execute();
$userResult = $stmt->get_result();
$user = $userResult->fetch_assoc();

if (!$user) {
    header("Location: admin.php");
    exit();
}

// Fetch patient forms
$formsQuery = "SELECT * FROM forms WHERE userID = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($formsQuery);
$stmt->bind_param("i", $userID);
$stmt->execute();
$formsResult = $stmt->get_result();

// Fetch patient appointments
$appointmentsQuery = "SELECT a.*, s.title as service_title, s.price, f.name as patient_name 
                      FROM appointments a 
                      LEFT JOIN services s ON a.serviceID = s.serviceID 
                      LEFT JOIN forms f ON a.formID = f.formID 
                      WHERE a.userID = ? 
                      ORDER BY a.appointment_date DESC, a.appointment_time DESC";
$stmt = $conn->prepare($appointmentsQuery);
$stmt->bind_param("i", $userID);
$stmt->execute();
$appointmentsResult = $stmt->get_result();

// Fetch video consultations
$consultationsQuery = "SELECT vc.*, d.name as doctor_name 
                       FROM video_consultations vc 
                       LEFT JOIN dermatologist d ON vc.dermatologistID = d.dermatologistID 
                       WHERE vc.userID = ? 
                       ORDER BY vc.created_at DESC";
$stmt = $conn->prepare($consultationsQuery);
$stmt->bind_param("i", $userID);
$stmt->execute();
$consultationsResult = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JSkin Admin - Patient Details</title>
    <link rel="stylesheet" href="admin_style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .patient-header {
            background: linear-gradient(135deg, #9b793f 0%, #c2b7a3 100%);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        
        .patient-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .info-item {
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 8px;
            backdrop-filter: blur(10px);
        }
        
        .info-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            opacity: 0.8;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 16px;
            font-weight: 600;
        }
        
        .section-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #e9ecef;
        }
        
        .section-title {
            color: #2d3e30;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #9b793f;
        }
        
        .form-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-field {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #9b793f;
        }
        
        .field-label {
            font-size: 12px;
            text-transform: uppercase;
            color: #666;
            margin-bottom: 5px;
            font-weight: 600;
        }
        
        .field-value {
            color: #333;
            font-size: 14px;
            line-height: 1.5;
        }
        
        .appointment-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid #9b793f;
            transition: all 0.3s ease;
        }
        
        .appointment-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .appointment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .appointment-date {
            font-size: 18px;
            font-weight: 600;
            color: #2d3e30;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-pending { background: #fff3cd; color: #856404; }
        .status-approved { background: #d4edda; color: #155724; }
        .status-rejected { background: #f8d7da; color: #721c24; }
        .status-completed { background: #d1ecf1; color: #0c5460; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        
        .appointment-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .back-btn {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        
        .back-btn:hover {
            background: linear-gradient(135deg, #495057 0%, #343a40 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(108, 117, 125, 0.4);
        }
        
        .no-data {
            text-align: center;
            color: #6c757d;
            font-style: italic;
            padding: 40px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .consultation-card {
            background: #e8f4fd;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid #4299e1;
        }
        
        .consultation-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .consultation-date {
            font-size: 16px;
            font-weight: 600;
            color: #2d3e30;
        }
    </style>
</head>
<body>
    <div class="container">
    <!-- Sidebar -->
        <aside class="sidebar">
            <h2>JSkin Admin</h2> 
            <nav>
                <a href="admin.php" class="active">Users</a>
                <a href="admin_appoinment.php">
                    Appointments
                    <?php if ($pendingCount > 0): ?>
                        <span class="notification-badge"><?php echo $pendingCount; ?></span>
                    <?php endif; ?>
                </a>
                <a href="admin_viewservices.php">Services</a>
                <a href="admin_walkin.php">Walk-in</a>
                <a href="logout.php">Logout</a>
            </nav>
        </aside>

        <div class="content">
            <a href="admin.php" class="back-btn">← Back to Users</a>
            
            <!-- Patient Header -->
            <div class="patient-header">
                <h1><?php echo htmlspecialchars($user['name'] ?: $user['username']); ?></h1>
                <div class="patient-info">
                    <div class="info-item">
                        <div class="info-label">User ID</div>
                        <div class="info-value">#<?php echo $user['userID']; ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Username</div>
                        <div class="info-value"><?php echo htmlspecialchars($user['username']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div class="info-value"><?php echo htmlspecialchars($user['email']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Member Since</div>
                        <div class="info-value"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></div>
                    </div>
                </div>
            </div>

            <!-- Patient Forms Section -->
            <div class="section-card">
                <h2 class="section-title">Patient Forms & Medical Information</h2>
                <?php if ($formsResult->num_rows > 0): ?>
                    <?php while ($form = $formsResult->fetch_assoc()): ?>
                        <div class="form-details">
                            <div class="form-field">
                                <div class="field-label">Full Name</div>
                                <div class="field-value"><?php echo htmlspecialchars($form['name']); ?></div>
                            </div>
                            <div class="form-field">
                                <div class="field-label">Age</div>
                                <div class="field-value"><?php echo htmlspecialchars($form['age']); ?> years</div>
                            </div>
                            <div class="form-field">
                                <div class="field-label">Date of Birth</div>
                                <div class="field-value"><?php echo date('M d, Y', strtotime($form['dob'])); ?></div>
                            </div>
                            <div class="form-field">
                                <div class="field-label">Gender</div>
                                <div class="field-value"><?php echo htmlspecialchars($form['gender']); ?></div>
                            </div>
                            <div class="form-field">
                                <div class="field-label">Phone</div>
                                <div class="field-value"><?php echo htmlspecialchars($form['phone']); ?></div>
                            </div>
                            <div class="form-field">
                                <div class="field-label">Emergency Contact</div>
                                <div class="field-value"><?php echo htmlspecialchars($form['emergency_contact']); ?></div>
                            </div>
                            <div class="form-field">
                                <div class="field-label">Address</div>
                                <div class="field-value"><?php echo nl2br(htmlspecialchars($form['address'])); ?></div>
                            </div>
                            <div class="form-field">
                                <div class="field-label">Medical Conditions</div>
                                <div class="field-value"><?php echo nl2br(htmlspecialchars($form['medical_conditions'] ?: 'None reported')); ?></div>
                            </div>
                            <div class="form-field">
                                <div class="field-label">Current Medications</div>
                                <div class="field-value"><?php echo nl2br(htmlspecialchars($form['current_medications'] ?: 'None reported')); ?></div>
                            </div>
                            <div class="form-field">
                                <div class="field-label">Allergies</div>
                                <div class="field-value"><?php echo nl2br(htmlspecialchars($form['allergies'] ?: 'None reported')); ?></div>
                            </div>
                            <div class="form-field">
                                <div class="field-label">Skin History</div>
                                <div class="field-value"><?php echo nl2br(htmlspecialchars($form['skin_history'] ?: 'None reported')); ?></div>
                            </div>
                            <div class="form-field">
                                <div class="field-label">Family Skin Cancer History</div>
                                <div class="field-value"><?php echo htmlspecialchars($form['family_skin_cancer'] ?: 'Not specified'); ?></div>
                            </div>
                            <div class="form-field">
                                <div class="field-label">Pregnancy Status</div>
                                <div class="field-value"><?php echo htmlspecialchars($form['pregnancy_status'] ?: 'Not specified'); ?></div>
                            </div>
                        </div>
                        <hr style="margin: 30px 0; border: 1px solid #e9ecef;">
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no-data">No patient forms submitted yet.</div>
                <?php endif; ?>
            </div>

            <!-- Appointments Section -->
            <div class="section-card">
                <h2 class="section-title">Appointment History</h2>
                <?php if ($appointmentsResult->num_rows > 0): ?>
                    <?php while ($appointment = $appointmentsResult->fetch_assoc()): ?>
                        <div class="appointment-card">
                            <div class="appointment-header">
                                <div class="appointment-date">
                                    <?php echo date('M d, Y', strtotime($appointment['appointment_date'])); ?> 
                                    at <?php echo date('g:i A', strtotime($appointment['appointment_time'])); ?>
                                </div>
                                <span class="status-badge status-<?php echo $appointment['status']; ?>">
                                    <?php echo ucfirst($appointment['status']); ?>
                                </span>
                            </div>
                            <div class="appointment-details">
                                <div class="form-field">
                                    <div class="field-label">Service</div>
                                    <div class="field-value"><?php echo htmlspecialchars($appointment['service_title'] ?: 'General Consultation'); ?></div>
                                </div>
                                <div class="form-field">
                                    <div class="field-label">Patient Name</div>
                                    <div class="field-value"><?php echo htmlspecialchars($appointment['patient_name']); ?></div>
                                </div>
                                <div class="form-field">
                                    <div class="field-label">Price</div>
                                    <div class="field-value">₱<?php echo number_format($appointment['price'], 2); ?></div>
                                </div>
                                <div class="form-field">
                                    <div class="field-label">Appointment ID</div>
                                    <div class="field-value">#<?php echo $appointment['appointmentID']; ?></div>
                                </div>
                            </div>
                            <?php if ($appointment['notes']): ?>
                                <div class="form-field" style="margin-top: 15px;">
                                    <div class="field-label">Notes</div>
                                    <div class="field-value"><?php echo nl2br(htmlspecialchars($appointment['notes'])); ?></div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no-data">No appointments scheduled yet.</div>
                <?php endif; ?>
            </div>

            <!-- Video Consultations Section -->
            <div class="section-card">
                <h2 class="section-title">Video Consultation History</h2>
                <?php if ($consultationsResult->num_rows > 0): ?>
                    <?php while ($consultation = $consultationsResult->fetch_assoc()): ?>
                        <div class="consultation-card">
                            <div class="consultation-header">
                                <div class="consultation-date">
                                    <?php if ($consultation['scheduled_datetime']): ?>
                                        Scheduled: <?php echo date('M d, Y g:i A', strtotime($consultation['scheduled_datetime'])); ?>
                                    <?php else: ?>
                                        Requested: <?php echo date('M d, Y g:i A', strtotime($consultation['created_at'])); ?>
                                    <?php endif; ?>
                                </div>
                                <span class="status-badge status-<?php echo $consultation['status']; ?>">
                                    <?php echo ucfirst($consultation['status']); ?>
                                </span>
                            </div>
                            <div class="appointment-details">
                                <div class="form-field">
                                    <div class="field-label">Doctor</div>
                                    <div class="field-value"><?php echo htmlspecialchars($consultation['doctor_name'] ?: 'Not assigned'); ?></div>
                                </div>
                                <div class="form-field">
                                    <div class="field-label">Consultation ID</div>
                                    <div class="field-value">#<?php echo $consultation['consultationID']; ?></div>
                                </div>
                                <?php if ($consultation['meeting_link']): ?>
                                    <div class="form-field">
                                        <div class="field-label">Meeting Link</div>
                                        <div class="field-value">
                                            <a href="<?php echo htmlspecialchars($consultation['meeting_link']); ?>" target="_blank" style="color: #4299e1;">
                                                Join Meeting
                                            </a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php if ($consultation['request_message']): ?>
                                <div class="form-field" style="margin-top: 15px;">
                                    <div class="field-label">Request Message</div>
                                    <div class="field-value"><?php echo nl2br(htmlspecialchars($consultation['request_message'])); ?></div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no-data">No video consultations requested yet.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>

