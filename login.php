<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="login_signup.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
  
<div class="card-container">
  <!-- Left: Image -->
  <div class="brand-section"></div>

  <!-- Right: Login form -->
  <div class="login-section">
    <form method="post">
      <h2>LOG IN</h2>
      <input type="text" name="Username" placeholder="Username" required>
      <input type="password" name="Password" placeholder="Password" required>
      <input type="submit" name="signin" value="Log In">
      <input type="button" value="Sign Up" onclick="window.location.href='signup.php'">
      <p>Don't have an account? <a href="signup.php">sign up</a></p>
    </form>
  </div>
</div>

</body>
</html>

<?php
session_start();
include 'connect.php';

if (isset($_POST['signin'])) {
    $username = $conn->real_escape_string($_POST['Username']);
    $password = $conn->real_escape_string($_POST['Password']);

    // Check in admin table
    $admin_sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $admin_result = $conn->query($admin_sql);

    if ($admin_result->num_rows > 0) {
        $_SESSION['Username'] = $username;
        $_SESSION['role'] = 'admin';
        echo "<script>alert('Admin Login Successful!');</script>";
        echo "<script>window.location.href='admin.php';</script>";
        exit();
    }

// Check in users table (patients)
$user_sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$user_result = $conn->query($user_sql);

if ($user_result->num_rows > 0) {
    $user_data = $user_result->fetch_assoc();
    
    $_SESSION['Username'] = $username;
    $_SESSION['UserID'] = $user_data['userID']; // ✅ Add this line
    $_SESSION['role'] = 'patient';
    
    echo "<script>alert('Patient Login Successful!');</script>";
    echo "<script>window.location.href='patient_dashboard.php';</script>";
    exit();
}


    // Check in dermatologist table
    $derma_sql = "SELECT * FROM dermatologist WHERE username='$username' AND password='$password'";
    $derma_result = $conn->query($derma_sql);

    if ($derma_result->num_rows > 0) {
        $_SESSION['Username'] = $username;
        $_SESSION['role'] = 'dermatologist';
        echo "<script>alert('Dermatologist Login Successful!');</script>";
        echo "<script>window.location.href='dermatologist_dashboard.php';</script>";
        exit();
    }

    // If none matched
    echo "<script>alert('Incorrect username or password!');</script>";
}

$conn->close();
?>
