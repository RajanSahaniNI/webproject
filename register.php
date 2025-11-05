<?php
include 'config.php';

$message = ''; // to show success or error message

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $conn->real_escape_string($_POST['name']);
  $email = $conn->real_escape_string($_POST['email']);
  $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

  // check if email already exists
  $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
  if ($check->num_rows > 0) {
    $message = '<div class="error-message">⚠️ This email is already registered. Please log in.</div>';
  } else {
    $query = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
    if ($conn->query($query)) {
      $message = '<div class="success-message">✅ Registration successful! You can now log in.</div>';
    } else {
      $message = '<div class="error-message">❌ Registration failed: ' . $conn->error . '</div>';
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Register | Employee Payroll System</title>
  <link rel="stylesheet" href="test.css">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    .success-message, .error-message {
      text-align: center;
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 15px;
      font-weight: 600;
      box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }
    .success-message {
      background: rgba(0, 255, 153, 0.08);
      color: #00ffb0;
      border: 1px solid rgba(0, 255, 153, 0.3);
    }
    .error-message {
      background: rgba(255, 80, 80, 0.08);
      color: #ff7b7b;
      border: 1px solid rgba(255, 80, 80, 0.3);
    }
    .success-message a {
      color: #00b8ff;
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <header class="main-header">
    <div class="header-logo">Employee Payroll System</div>
  </header>

  <main class="split-layout">
    <!-- Left Section -->
    <section class="welcome-section">
      <div class="welcome-content">
        <img src="WhatsApp Image 2025-11-02 at 16.43.02_b4d5f509.jpg" alt="Company Logo" class="logo" />
        <h1>Welcome to <span>EPS Portal</span></h1>
        <p>
          Simplify your HR operations with our secure and automated payroll
          management system. Designed for accuracy, speed, and transparency.
        </p>
        <ul>
          <li>✔ Automated Payroll Calculations</li>
          <li>✔ Secure Employee Data Access</li>
          <li>✔ Real-Time Attendance Integration</li>
        </ul>
      </div>
    </section>

    <!-- Right Section: Register Form -->
    <section class="login-section">
      <div class="container">
        <h2>Register</h2>

        <!-- Message area -->
        <?php echo $message; ?>

        <form action="" method="POST" id="registerForm">
          <label>Name</label>
          <input type="text" name="name" required>

          <label>Email</label>
          <input type="email" name="email" required>

          <label>Password</label>
          <input type="password" name="password" required>

          <button type="submit">Register</button>
          <div class="link">
            Already registered? <a href="login.php">Login here</a>
          </div>
        </form>
      </div>
    </section>
  </main>

  <footer class="main-footer">
    <div>
      &copy; <?php echo date('Y'); ?> Employee Payroll System. All rights reserved. Developed by Rajan.
    </div>
  </footer>
</body>
</html>

