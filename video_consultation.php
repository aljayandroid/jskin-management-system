<?php
session_start();
include 'connect.php';

// Check if user is logged in
if (!isset($_SESSION['Username']) || $_SESSION['role'] !== 'patient') {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION['UserID'];

// Handle consultation request submission
if (isset($_POST['request_consultation'])) {
    $dermatologistID = $_POST['dermatologistID'];
    $message = $conn->real_escape_string($_POST['message']);
    
    $query = "INSERT INTO video_consultations (userID, dermatologistID, request_message, status) 
              VALUES ('$userID', '$dermatologistID', '$message', 'pending')";
    
    if ($conn->query($query)) {
        echo "<script>alert('Consultation request sent successfully!'); window.location.href='video_consultation.php';</script>";
    } else {
        echo "<script>alert('Error sending request: " . $conn->error . "');</script>";
    }
}

// Get available dermatologists
$dermatologists_query = "SELECT * FROM dermatologist WHERE availability_status = 'available' ORDER BY name";
$dermatologists_result = $conn->query($dermatologists_query);

// Get user's consultation requests
$user_consultations_query = "SELECT vc.*, d.name as doctor_name, d.specialization 
                             FROM video_consultations vc 
                             JOIN dermatologist d ON vc.dermatologistID = d.dermatologistID 
                             WHERE vc.userID = '$userID' 
                             ORDER BY vc.created_at DESC";
$user_consultations_result = $conn->query($user_consultations_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Consultation - JSkin</title>
    <link rel="stylesheet" href="navbar_style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .main-content {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        
        .consultation-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .section {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .section h2 {
            background: linear-gradient(135deg, #9b793f 0%, #c2b7a3 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .doctor-card {
            background: #f7fafc;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border: 2px solid transparent;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .doctor-card:hover {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.05);
        }
        
        .doctor-card.selected {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.1);
        }
        
        .doctor-info h3 {
            color: #2d3748;
            margin-bottom: 0.5rem;
        }
        
        .doctor-info p {
            color: #4a5568;
            margin-bottom: 0.25rem;
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.875rem;
            font-weight: 600;
            background: #c6f6d5;
            color: #22543d;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }
        
        .form-group textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            resize: vertical;
            min-height: 120px;
            transition: all 0.3s ease;
        }
        
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .submit-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        .submit-btn:disabled {
            background: #a0aec0;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        .consultation-card {
            background: #f7fafc;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border-left: 4px solid #667eea;
        }
        
        .consultation-status {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.875rem;
            font-weight: 600;
        }
        
        .status-pending {
            background: #fed7aa;
            color: #c05621;
        }
        
        .status-accepted {
            background: #c6f6d5;
            color: #22543d;
        }
        
        .status-rejected {
            background: #fed7d7;
            color: #c53030;
        }
        
        .meeting-link {
            background: #e6fffa;
            border: 1px solid #81e6d9;
            border-radius: 8px;
            padding: 1rem;
            margin-top: 1rem;
        }
        
        .meeting-link a {
            color: #2b6cb0;
            text-decoration: none;
            font-weight: 600;
        }
        
        .meeting-link a:hover {
            text-decoration: underline;
        }
        
    </style>
</head>
<body>
  <!-- Navigation -->
  <header class="navbar">
    <div class="logo">JSkin</div>
    <div class="nav-center">
      <a href="patient_dashboard.php">Home</a>
      <a href="services.php">Services</a>
      <a href="#">Dermatologist</a>
      <a href="patient_about.php">About</a>
    </div>
    <form method="GET" action="search.php" class="nav-search">
      <input type="text" name="search" placeholder="Search..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
      <button type="submit">Search</button>
      <a href="#" class="profile-icon"><i class="fa fa-user"></i></a>
    </form>
  </header>

    <div class="main-content">
        <h1 style="text-align: center; margin-bottom: 1rem; background: #222; -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-size: 2.5rem; font-weight: 800;">Video Consultation</h1>
        <p style="text-align: center; color: #4a5568; margin-bottom: 2rem;">Connect with our dermatologists for online consultations</p>
        
        <div class="consultation-container">
            <!-- Request New Consultation -->
            <div class="section">
                <h2><i class="fas fa-video"></i> Request Consultation</h2>
                
                <?php if ($dermatologists_result->num_rows > 0): ?>
                    <form method="POST" id="consultationForm">
                        <div class="form-group">
                            <label>Select Dermatologist:</label>
                            <div id="doctorsList">
                                <?php while ($doctor = $dermatologists_result->fetch_assoc()): ?>
                                    <div class="doctor-card" data-doctor-id="<?= $doctor['dermatologistID'] ?>">
                                        <div class="doctor-info">
                                            <h3><?= htmlspecialchars($doctor['name']) ?></h3>
                                            <p><strong>Specialization:</strong> <?= htmlspecialchars($doctor['specialization']) ?></p>
                                            <p><strong>Contact:</strong> <?= htmlspecialchars($doctor['contact_number']) ?></p>
                                            <span class="status-badge">Available</span>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                            <input type="hidden" name="dermatologistID" id="selectedDoctorID" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Describe your concern:</label>
                            <textarea name="message" id="message" placeholder="Please describe your skin concern, symptoms, or questions you'd like to discuss with the dermatologist..." required></textarea>
                        </div>
                        
                        <button type="submit" name="request_consultation" class="submit-btn" id="submitBtn" disabled>
                            <i class="fas fa-paper-plane"></i> Send Consultation Request
                        </button>
                    </form>
                <?php else: ?>
                    <div style="text-align: center; padding: 2rem; color: #4a5568;">
                        <i class="fas fa-user-md" style="font-size: 3rem; color: #cbd5e0; margin-bottom: 1rem;"></i>
                        <h3>No dermatologists available</h3>
                        <p>All dermatologists are currently busy. Please try again later.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- My Consultation Requests -->
            <div class="section">
                <h2><i class="fas fa-history"></i> My Consultation Requests</h2>
                
                <?php if ($user_consultations_result->num_rows > 0): ?>
                    <div style="max-height: 500px; overflow-y: auto;">
                        <?php while ($consultation = $user_consultations_result->fetch_assoc()): ?>
                            <div class="consultation-card">
                                <div style="display: flex; justify-content: between; align-items: start; margin-bottom: 1rem;">
                                    <div>
                                        <h3 style="color: #2d3748; margin-bottom: 0.5rem;">Dr. <?= htmlspecialchars($consultation['doctor_name']) ?></h3>
                                        <p style="color: #4a5568; margin-bottom: 0.5rem;"><?= htmlspecialchars($consultation['specialization']) ?></p>
                                        <p style="color: #4a5568; font-size: 0.9rem;">Requested: <?= date('M j, Y g:i A', strtotime($consultation['created_at'])) ?></p>
                                    </div>
                                    <span class="consultation-status status-<?= $consultation['status'] ?>"><?= ucfirst($consultation['status']) ?></span>
                                </div>
                                
                                <div style="background: white; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                                    <p style="color: #2d3748;"><strong>Your message:</strong></p>
                                    <p style="color: #4a5568; margin-top: 0.5rem;"><?= htmlspecialchars($consultation['request_message']) ?></p>
                                </div>
                                
                                <?php if ($consultation['status'] === 'accepted' && $consultation['meeting_link']): ?>
                                    <div class="meeting-link">
                                        <p style="margin-bottom: 0.5rem;"><strong>Consultation Scheduled:</strong></p>
                                        <p style="margin-bottom: 0.5rem;">📅 <?= date('M j, Y g:i A', strtotime($consultation['scheduled_datetime'])) ?></p>
                                        <p><strong>Meeting Link:</strong> <a href="<?= htmlspecialchars($consultation['meeting_link']) ?>" target="_blank">Join Video Call</a></p>
                                    </div>
                                <?php elseif ($consultation['status'] === 'rejected'): ?>
                                    <div style="background: #fed7d7; border: 1px solid #feb2b2; border-radius: 8px; padding: 1rem; margin-top: 1rem; color: #c53030;">
                                        <p><strong>Request Declined</strong></p>
                                        <p style="margin-top: 0.5rem;">The dermatologist was unable to accept your consultation request. Please try requesting another available dermatologist.</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 2rem; color: #4a5568;">
                        <i class="fas fa-comments" style="font-size: 3rem; color: #cbd5e0; margin-bottom: 1rem;"></i>
                        <h3>No consultation requests</h3>
                        <p>You haven't made any consultation requests yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Profile Dropdown -->
    <div id="profileDropdown" class="profile-dropdown">
        <div class="profile-info">
            <div class="profile-avatar"><i class="fa fa-user"></i></div>
            <div class="profile-name"><?= htmlspecialchars($_SESSION['Username']) ?></div>
        </div>
        <a href="logout.php" class="logout-link">Logout</a>
    </div>

    <script>
        // Doctor selection functionality
        const doctorCards = document.querySelectorAll('.doctor-card');
        const selectedDoctorInput = document.getElementById('selectedDoctorID');
        const submitBtn = document.getElementById('submitBtn');
        
        doctorCards.forEach(card => {
            card.addEventListener('click', function() {
                // Remove selected class from all cards
                doctorCards.forEach(c => c.classList.remove('selected'));
                // Add selected class to clicked card
                this.classList.add('selected');
                // Set hidden input value
                selectedDoctorInput.value = this.dataset.doctorId;
                // Enable submit button
                submitBtn.disabled = false;
            });
        });
        
        // Profile dropdown functionality
        const profileIcon = document.querySelector('.profile-icon');
        const dropdown = document.getElementById('profileDropdown');

        profileIcon.addEventListener('click', function (e) {
            e.preventDefault();
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        });

        window.addEventListener('click', function (e) {
            if (!profileIcon.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.style.display = 'none';
            }
        });
    </script>
</body>
</html>

