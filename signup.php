<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <link rel="stylesheet" href="login_signup.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

</head>
<body>
<div class="card-container">
  <div class="brand-section"></div>

  <div class="login-section">
    <form class="signup-form" method="post">
      <h2>Sign up</h2>
      <input type="text" placeholder="Name" name="name" required>
      <input type="text" placeholder="Username" name="username" required>
      <input type="email" placeholder="Email address" name="email" required>
      <input type="password" id="password" placeholder="Enter password" name="password" required>
      <input type="password" id="confirm_password" placeholder="Confirm password" name="confirm_password" required>

      <label class="show-password">
        <input type="checkbox" onclick="togglePassword()"> Show Password
      </label>

      <input type="submit" value="Sign up" name="signup">
      <p>Already have an account? <a href="login.php">Login here</a></p>
    </form>
  </div>
</div>

    <script>
        function togglePassword() {
            const pass = document.getElementById("password");
            const confirmPass = document.getElementById("confirm_password");
            const type = pass.type === "password" ? "text" : "password";
            pass.type = type;
            confirmPass.type = type;
        }

        document.querySelector(".signup-form").addEventListener("submit", function(e) {
            const pass = document.getElementById("password").value;
            const confirmPass = document.getElementById("confirm_password").value;
            if (pass !== confirmPass) {
                alert("Passwords do not match.");
                e.preventDefault();
            }
        });
    </script>

</body>
</html>

<?php

include 'connect.php';

if (isset($_POST['signup'])) {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match.');</script>";
    } else {
        $sql = "INSERT INTO `users` (`name`, `username`, `email`, `password`)
                VALUES ('$name', '$username', '$email', '$password')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>
                    alert('Successfully Registered! Congrats!');
                    window.location.href='login.php';
                  </script>";
        } else {
            echo "<script>alert('Error: " . $conn->error . "');</script>";
        }

        $conn->close();
    }
}
?>
