<?php
session_start();
include 'config.php'; // Database connection

$error = ""; // For storing error message

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Check if user exists
    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Incorrect password. Please try again.";
        }
    } else {
        $error = "No account found with this email.";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | Employee Payroll System</title>
  <link rel="stylesheet" href="test.css" />
  <style>
    /* Error message style */
    .error-message {
      background: rgba(255, 0, 0, 0.1);
      color: #ff4b4b;
      border: 1px solid rgba(255, 0, 0, 0.3);
      padding: 10px;
      border-radius: 6px;
      margin-top: 10px;
      text-align: center;
      animation: fadeIn 0.4s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-5px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <header class="main-header">
    <div class="header-logo">Employee Payroll System</div>
  </header>

  <main class="split-layout">
    <!-- Left Section: Transparent Welcome Area -->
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

    <!-- Right Section: Login -->
    <section class="login-section">
      <div class="container">
        <h2>Employee Login</h2>

        <!-- Show error message if login fails -->
        <?php if (!empty($error)): ?>
          <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="" method="POST" id="loginForm">
          <label>Email</label>
          <input type="email" name="email" required/>
          <label>Password</label>
          <input type="password" name="password" required/>
          <button type="submit">Login</button>
          <div class="link">
            No account? <a href="register.php">Register</a>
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
