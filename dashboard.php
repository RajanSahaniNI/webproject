<?php
session_start();
if(!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | Employee Payroll System</title>
  <link rel="stylesheet" href="testdash.css">
</head>
<body>
  <!-- ---------- Header ---------- -->
  <header class="main-header">
    <div class="header-logo">Employee Payroll System</div>
    <nav >
      <a href="dashboard.php">Home</a>
      <a href="contactus.php">Contact Us</a>
      <a href="logout.php" class="logout-btn">Logout</a>
    </nav>
  </header>

  <!-- ---------- Main Content ---------- -->
  <main>
    <div class="container">
      <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h2>
      <ul>
        <li><a href="employees.php">Manage Employees</a></li>
        <li><a href="attendance.php">Record Attendance</a></li>
        <li><a href="allowances.php">Add Allowances</a></li>
        <li><a href="deductions.php">Add Deductions</a></li>
        <li><a href="payroll.php">Generate Payroll Report</a></li>
      </ul>
    </div>
  </main>

  <!-- ---------- Footer ---------- -->
  <footer class="main-footer">
    <div>
      &copy; <?php echo date('Y'); ?> Employee Payroll System. All rights reserved. Developed by Rajan.
    </div>
  </footer>
</body>
</html>
