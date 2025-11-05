<?php
// header.php
// Expect session_start() to have already run in the including file.
// You can include config.php earlier if needed.
?>
<header class="main-header">
  <div class="header-inner">
    <div class="header-logo">Employee Payroll System</div>
    <nav class="main-nav" aria-label="Main navigation">
      <a href="employees.php">Employees</a>
      <a href="attendance.php">Attendance</a>
      <a href="allowances.php">Allowances</a>
      <a href="deductions.php">Deductions</a>
    </nav>
  </div>
</header>
