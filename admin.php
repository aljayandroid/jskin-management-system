<?php
session_start();
include 'connect.php';
include 'get_pending_count.php';

if (isset($_GET['delete'])) {
    $userID = intval($_GET['delete']);
    $deleteQuery = "DELETE FROM users WHERE userID = $userID";
    $conn->query($deleteQuery);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

$pendingCount = getPendingAppointmentsCount($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>jskin-admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <aside class="sidebar">
            <h2>JSkin Admin</h2> 
            <nav>
                <a href="#" class="active">Users</a>
                <a href="admin_appoinment.php" class="nav-with-badge">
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
            <header>
                <h1>User Management</h1>
            </header>

            <section>
                <table>
                    <tr>
                        <th>User ID</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Action</th> 
                    </tr>
                    <?php
                    $sql = "SELECT userID, name, username, email FROM users";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>" . htmlspecialchars($row['userID']) . "</td>
                                    <td>" . htmlspecialchars($row['name']) . "</td>
                                    <td>" . htmlspecialchars($row['username']) . "</td>
                                    <td>" . htmlspecialchars($row['email']) . "</td>
                                    <td>
                                        <a href='view_patient.php?userID=" . $row['userID'] . "' class='btn-view'>View</a>
                                        <a href='?delete=" . $row['userID'] . "' onclick=\"return confirm('Are you sure you want to delete this user?');\" class='btn-delete'>Delete</a>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No users found</td></tr>";
                    }
                    ?>
                </table>
            </section>
        </div>
    </div>
</body>
</html>
