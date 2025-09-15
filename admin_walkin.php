<?php
session_start();
include 'connect.php';
include 'get_pending_count.php';

$pendingCount = getPendingAppointmentsCount($conn);

// Handle search and filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$date_filter = isset($_GET['date']) ? $_GET['date'] : '';

// Build the query
$sql = "SELECT a.appointmentID, a.appointment_date, a.appointment_time, a.status, a.created_at,
               f.name, f.email, f.phone, 
               s.title as service_name
        FROM appointments a
        LEFT JOIN forms f ON a.formID = f.formID
        LEFT JOIN services s ON a.serviceID = s.serviceID
        WHERE 1=1";

$params = [];
$types = "";

if (!empty($search)) {
    $sql .= " AND (f.name LIKE ? OR f.email LIKE ? OR f.phone LIKE ? OR s.title LIKE ?)";
    $search_param = "%$search%";
    $params = array_merge($params, [$search_param, $search_param, $search_param, $search_param]);
    $types .= "ssss";
}

if (!empty($status_filter)) {
    $sql .= " AND a.status = ?";
    $params[] = $status_filter;
    $types .= "s";
}

if (!empty($date_filter)) {
    $sql .= " AND a.appointment_date = ?";
    $params[] = $date_filter;
    $types .= "s";
}

$sql .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JSkin Admin - Walk-in Management</title>
    <link rel="stylesheet" href="admin_style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .walkin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .add-walkin-btn {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        }

        .add-walkin-btn:hover {
            background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
            color: white;
        }

        .search-filter-section {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .search-filter-title {
            font-size: 18px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 16px;
            align-items: end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        .filter-group label {
            font-weight: 500;
            color: #4a5568;
            margin-bottom: 6px;
            font-size: 14px;
        }

        .filter-group input,
        .filter-group select {
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .filter-group input:focus,
        .filter-group select:focus {
            outline: none;
            border-color: #9b793f;
            box-shadow: 0 0 0 3px rgba(155, 121, 63, 0.1);
        }

        .apply-filters-btn {
            background: linear-gradient(135deg, #3182ce 0%, #2b77cb 100%);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .apply-filters-btn:hover {
            background: linear-gradient(135deg, #2c5aa0 0%, #2553a8 100%);
            transform: translateY(-1px);
        }

        .appointments-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .appointment-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border-left: 4px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .appointment-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .appointment-card.pending {
            border-left-color: #ed8936;
        }

        .appointment-card.approved {
            border-left-color: #48bb78;
        }

        .appointment-card.completed {
            border-left-color: #4299e1;
        }

        .appointment-card.rejected {
            border-left-color: #f56565;
        }

        .appointment-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 16px;
        }

        .patient-name {
            font-size: 18px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 4px;
        }

        .appointment-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending {
            background: #fed7aa;
            color: #c05621;
        }

        .status-approved {
            background: #c6f6d5;
            color: #22543d;
        }

        .status-completed {
            background: #bee3f8;
            color: #2a69ac;
        }

        .status-rejected {
            background: #fed7d7;
            color: #c53030;
        }

        .appointment-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 12px;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #4a5568;
            font-size: 14px;
        }

        .detail-item i {
            color: #9b793f;
            width: 16px;
        }

        .no-appointments {
            text-align: center;
            padding: 60px 20px;
            color: #718096;
        }

        .no-appointments i {
            font-size: 48px;
            color: #e2e8f0;
            margin-bottom: 16px;
        }

        @media (max-width: 768px) {
            .filter-form {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .walkin-header {
                flex-direction: column;
                gap: 16px;
                align-items: stretch;
            }

            .appointment-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <aside class="sidebar">
            <h2>JSkin Admin</h2> 
            <nav>
                <a href="admin.php">Users</a>
                <a href="admin_appoinment.php" class="nav-with-badge">
                    Appointments
                    <?php if ($pendingCount > 0): ?>
                        <span class="notification-badge"><?php echo $pendingCount; ?></span>
                    <?php endif; ?>
                </a>
                <a href="admin_viewservices.php">Services</a>
                <a href="#" class="active">Walk-in</a>
                <a href="logout.php">Logout</a>
            </nav>
        </aside>

        <div class="content">
            <div class="walkin-header">
                <h1>Walk-in Appointment Management</h1>
                <a href="admin_walkin_booking.php" class="add-walkin-btn">
                    <i class="fas fa-plus"></i>
                    Add Walk-in Patient
                </a>
            </div>

            <div class="search-filter-section">
                <div class="search-filter-title">
                    <i class="fas fa-search"></i>
                    Search & Filter Appointments
                </div>
                
                <form method="GET" class="filter-form">
                    <div class="filter-group">
                        <label for="search">Search:</label>
                        <input type="text" 
                               id="search" 
                               name="search" 
                               value="<?php echo htmlspecialchars($search); ?>"
                               placeholder="Name, Service, Email, Phone, Time...">
                    </div>
                    
                    <div class="filter-group">
                        <label for="status">Status:</label>
                        <select id="status" name="status">
                            <option value="">All</option>
                            <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="approved" <?php echo $status_filter === 'approved' ? 'selected' : ''; ?>>Approved</option>
                            <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                            <option value="rejected" <?php echo $status_filter === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="date">Date:</label>
                        <input type="date" 
                               id="date" 
                               name="date" 
                               value="<?php echo htmlspecialchars($date_filter); ?>">
                    </div>
                    
                    <button type="submit" class="apply-filters-btn">
                        <i class="fas fa-filter"></i>
                        Apply Filters
                    </button>
                </form>
            </div>

            <div class="appointments-list">
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <div class="appointment-card <?php echo $row['status']; ?>">
                            <div class="appointment-header">
                                <div>
                                    <div class="patient-name"><?php echo htmlspecialchars($row['name'] ?: 'N/A'); ?></div>
                                </div>
                                <span class="appointment-status status-<?php echo $row['status']; ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </div>
                            
                            <div class="appointment-details">
                                <div class="detail-item">
                                    <i class="fas fa-calendar"></i>
                                    <span><strong>Date:</strong> <?php echo date('Y-m-d', strtotime($row['appointment_date'])); ?></span>
                                </div>
                                
                                <div class="detail-item">
                                    <i class="fas fa-clock"></i>
                                    <span><strong>Time:</strong> <?php echo date('h:i A', strtotime($row['appointment_time'])); ?></span>
                                </div>
                                
                                <div class="detail-item">
                                    <i class="fas fa-stethoscope"></i>
                                    <span><strong>Service:</strong> <?php echo htmlspecialchars($row['service_name'] ?: 'N/A'); ?></span>
                                </div>
                                
                                <div class="detail-item">
                                    <i class="fas fa-envelope"></i>
                                    <span><strong>Email:</strong> <?php echo htmlspecialchars($row['email'] ?: 'N/A'); ?></span>
                                </div>
                                
                                <div class="detail-item">
                                    <i class="fas fa-phone"></i>
                                    <span><strong>Phone:</strong> <?php echo htmlspecialchars($row['phone'] ?: 'N/A'); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no-appointments">
                        <i class="fas fa-calendar-times"></i>
                        <h3>No appointments found</h3>
                        <p>No appointments match your current search criteria.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>

