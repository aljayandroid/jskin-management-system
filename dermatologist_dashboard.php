<?php
include 'connect.php';
session_start();

// Check if user is logged in as dermatologist
if (!isset($_SESSION['Username']) || $_SESSION['role'] !== 'dermatologist') {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['Username'];
$dermatologist_query = "SELECT * FROM dermatologist WHERE username = '$username'";
$dermatologist_result = $conn->query($dermatologist_query);
$dermatologist = $dermatologist_result->fetch_assoc();

// Handle status update
if (isset($_POST['update_status'])) {
    $new_status = $_POST['availability_status'];
    $update_query = "UPDATE dermatologist SET availability_status = '$new_status' WHERE username = '$username'";
    $conn->query($update_query);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Handle consultation response
if (isset($_POST['respond_consultation'])) {
    $consultation_id = $_POST['consultation_id'];
    $response = $_POST['response'];
    $meeting_link = $_POST['meeting_link'] ?? '';
    $scheduled_datetime = $_POST['scheduled_datetime'] ?? '';
    
    $update_consultation = "UPDATE video_consultations SET 
                           status = '$response', 
                           meeting_link = '$meeting_link',
                           scheduled_datetime = '$scheduled_datetime'
                           WHERE consultationID = $consultation_id";
    $conn->query($update_consultation);
    
    // Add response message to chat
    $message = $response === 'accepted' ? 
        "Consultation accepted. Meeting scheduled for $scheduled_datetime. Join link: $meeting_link" :
        "Consultation request has been declined.";
    
    $chat_query = "INSERT INTO chat_messages (consultationID, sender_type, sender_id, message) 
                   VALUES ($consultation_id, 'dermatologist', {$dermatologist['dermatologistID']}, '$message')";
    $conn->query($chat_query);
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Get pending consultation requests
$consultation_query = "SELECT vc.*, u.name as patient_name, u.email as patient_email 
                       FROM video_consultations vc 
                       JOIN users u ON vc.userID = u.userID 
                       WHERE vc.dermatologistID = {$dermatologist['dermatologistID']} 
                       ORDER BY vc.created_at DESC";
$consultation_result = $conn->query($consultation_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dermatologist Dashboard - JSkin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <aside class="sidebar">
            <h2>JSkin Dermatologist</h2>
            <nav>
                <a href="#" class="active">Dashboard</a>
                <a href="#consultations">Video Consultations</a>
                <a href="#profile">Profile</a>
                <a href="logout.php">Logout</a>
            </nav>
        </aside>

        <div class="content">
            <header>
                <h1>Welcome, Dr. <?= htmlspecialchars($dermatologist['name']) ?></h1>
            </header>

            <!-- Status Update Section -->
            <section style="background: white; padding: 2rem; border-radius: 16px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08); margin-bottom: 2rem;">
                <h2 style="margin-bottom: 1rem; color: #2d3748;">Availability Status</h2>
                <form method="POST" style="display: flex; gap: 1rem; align-items: center;">
                    <select name="availability_status" style="padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px;">
                        <option value="available" <?= $dermatologist['availability_status'] === 'available' ? 'selected' : '' ?>>Available</option>
                        <option value="busy" <?= $dermatologist['availability_status'] === 'busy' ? 'selected' : '' ?>>Busy</option>
                        <option value="offline" <?= $dermatologist['availability_status'] === 'offline' ? 'selected' : '' ?>>Offline</option>
                    </select>
                    <button type="submit" name="update_status" class="btn" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; cursor: pointer;">Update Status</button>
                </form>
                <p style="margin-top: 0.5rem; color: #4a5568;">Current Status: <strong style="color: <?= $dermatologist['availability_status'] === 'available' ? '#48bb78' : ($dermatologist['availability_status'] === 'busy' ? '#ed8936' : '#f56565') ?>"><?= ucfirst($dermatologist['availability_status']) ?></strong></p>
            </section>

            <!-- Video Consultations Section -->
            <section id="consultations">
                <h2 style="margin-bottom: 1.5rem; color: #2d3748;">Video Consultation Requests</h2>
                
                <?php if ($consultation_result->num_rows > 0): ?>
                    <div style="display: grid; gap: 1.5rem;">
                        <?php while ($consultation = $consultation_result->fetch_assoc()): ?>
                            <div style="background: white; padding: 2rem; border-radius: 16px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08); border-left: 4px solid <?= $consultation['status'] === 'pending' ? '#ed8936' : ($consultation['status'] === 'accepted' ? '#48bb78' : '#f56565') ?>;">
                                <div style="display: flex; justify-content: between; align-items: start; margin-bottom: 1rem;">
                                    <div>
                                        <h3 style="color: #2d3748; margin-bottom: 0.5rem;">Patient: <?= htmlspecialchars($consultation['patient_name']) ?></h3>
                                        <p style="color: #4a5568; margin-bottom: 0.5rem;">Email: <?= htmlspecialchars($consultation['patient_email']) ?></p>
                                        <p style="color: #4a5568; margin-bottom: 1rem;">Requested: <?= date('M j, Y g:i A', strtotime($consultation['created_at'])) ?></p>
                                    </div>
                                    <span style="background: <?= $consultation['status'] === 'pending' ? '#fed7aa' : ($consultation['status'] === 'accepted' ? '#c6f6d5' : '#fed7d7') ?>; color: <?= $consultation['status'] === 'pending' ? '#c05621' : ($consultation['status'] === 'accepted' ? '#22543d' : '#c53030') ?>; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.875rem; font-weight: 600;"><?= ucfirst($consultation['status']) ?></span>
                                </div>
                                
                                <div style="background: #f7fafc; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                                    <p style="color: #2d3748;"><strong>Message:</strong></p>
                                    <p style="color: #4a5568; margin-top: 0.5rem;"><?= htmlspecialchars($consultation['request_message']) ?></p>
                                </div>

                                <?php if ($consultation['status'] === 'pending'): ?>
                                    <form method="POST" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: end;">
                                        <input type="hidden" name="consultation_id" value="<?= $consultation['consultationID'] ?>">
                                        
                                        <div style="flex: 1; min-width: 200px;">
                                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2d3748;">Scheduled Date & Time:</label>
                                            <input type="datetime-local" name="scheduled_datetime" style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px;" required>
                                        </div>
                                        
                                        <div style="flex: 1; min-width: 200px;">
                                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2d3748;">Meeting Link:</label>
                                            <input type="url" name="meeting_link" placeholder="https://meet.google.com/..." style="width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px;" required>
                                        </div>
                                        
                                        <div style="display: flex; gap: 0.5rem;">
                                            <button type="submit" name="respond_consultation" value="accepted" name="response" style="background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">Accept</button>
                                            <button type="submit" name="respond_consultation" value="rejected" name="response" style="background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%); color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;" onclick="this.form.scheduled_datetime.required=false; this.form.meeting_link.required=false;">Decline</button>
                                        </div>
                                    </form>
                                <?php elseif ($consultation['status'] === 'accepted'): ?>
                                    <div style="background: #c6f6d5; padding: 1rem; border-radius: 8px; color: #22543d;">
                                        <p><strong>Scheduled:</strong> <?= date('M j, Y g:i A', strtotime($consultation['scheduled_datetime'])) ?></p>
                                        <p><strong>Meeting Link:</strong> <a href="<?= htmlspecialchars($consultation['meeting_link']) ?>" target="_blank" style="color: #2b6cb0; text-decoration: underline;"><?= htmlspecialchars($consultation['meeting_link']) ?></a></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div style="background: white; padding: 3rem; border-radius: 16px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08); text-align: center;">
                        <i class="fas fa-video" style="font-size: 3rem; color: #cbd5e0; margin-bottom: 1rem;"></i>
                        <h3 style="color: #4a5568; margin-bottom: 0.5rem;">No consultation requests</h3>
                        <p style="color: #718096;">You'll see video consultation requests from patients here.</p>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>

    <script>
        // Auto-refresh every 30 seconds to check for new consultation requests
        setTimeout(function() {
            location.reload();
        }, 30000);
    </script>
</body>
</html>

