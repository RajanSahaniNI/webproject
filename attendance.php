<?php
session_start();                      // must be before any output
include 'config.php';

// auth check
if(!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

// Handle POST: insert attendance then redirect with flash message
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $emp_id = (int)($_POST['emp_id'] ?? 0);
  $date = trim($_POST['date'] ?? '');
  $status = trim($_POST['status'] ?? '');

  // basic validation
  if ($emp_id > 0 && $date !== '' && ($status === 'Present' || $status === 'Absent')) {

    // 1) check if attendance already exists for this emp_id + date
    $checkStmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM attendance WHERE emp_id = ? AND date = ?");
    if ($checkStmt) {
      $checkStmt->bind_param("is", $emp_id, $date);
      $checkStmt->execute();
      $res = $checkStmt->get_result();
      $row = $res->fetch_assoc();
      $already = (int)($row['cnt'] ?? 0);
      $checkStmt->close();

      if ($already > 0) {
        // already present — flash error and redirect
        $_SESSION['flash_attendance_error'] = "Attendance already marked for this employee on {$date}.";
        header("Location: attendance.php");
        exit();
      }
    } else {
      // if check statement fails for some reason, prevent blind insert
      $_SESSION['flash_attendance_error'] = "Unable to verify existing attendance. Try again.";
      header("Location: attendance.php");
      exit();
    }

    // 2) insert since not present
    $stmt = $conn->prepare("INSERT INTO attendance (emp_id, date, status) VALUES (?, ?, ?)");
    if ($stmt) {
      $stmt->bind_param("iss", $emp_id, $date, $status);
      if ($stmt->execute()) {
        $stmt->close();
        // set success flash and redirect (PRG)
        $_SESSION['flash_attendance'] = "Attendance marked for {$date}.";
        header("Location: attendance.php");
        exit();
      } else {
        $stmt->close();
        $_SESSION['flash_attendance_error'] = "Failed to record attendance. Please try again.";
        header("Location: attendance.php");
        exit();
      }
    } else {
      $_SESSION['flash_attendance_error'] = "Unable to prepare database statement.";
      header("Location: attendance.php");
      exit();
    }

  } else {
    $_SESSION['flash_attendance_error'] = "Invalid input.";
    header("Location: attendance.php");
    exit();
  }
}

// Fetch employees for the select
$employees = $conn->query("SELECT id, name FROM employee ORDER BY name ASC");

// include header AFTER session_start and auth check
include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Attendance | Payroll System</title>
  <link rel="stylesheet" href="combined_styles.css">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    /* quick styles for flash message */
    .flash {
      padding: 12px 16px;
      margin: 12px 0;
      border-radius: 6px;
      background: linear-gradient(90deg, rgba(16,185,129,0.12), rgba(16,185,129,0.06));
      color: #9fe6c9;
      border: 1px solid rgba(16,185,129,0.18);
    }
    .flash-error {
      padding: 12px 16px;
      margin: 12px 0;
      border-radius: 6px;
      background: linear-gradient(90deg, rgba(239,68,68,0.08), rgba(239,68,68,0.04));
      color: #ffb3b3;
      border: 1px solid rgba(239,68,68,0.12);
    }

    /* small inline overrides for table actions */
    .actions a { margin-right: 8px; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Record Attendance</h2>

    <?php
      // show success flash (once) or error
      if (!empty($_SESSION['flash_attendance'])) {
        echo '<div class="flash">' . htmlspecialchars($_SESSION['flash_attendance']) . '</div>';
        unset($_SESSION['flash_attendance']);
      }
      if (!empty($_SESSION['flash_attendance_error'])) {
        echo '<div class="flash-error">' . htmlspecialchars($_SESSION['flash_attendance_error']) . '</div>';
        unset($_SESSION['flash_attendance_error']);
      }
    ?>

    <form method="POST">
      <label>Employee</label>
      <select name="emp_id" required>
        <?php while($r = $employees->fetch_assoc()): ?>
          <option value="<?php echo (int)$r['id']; ?>"><?php echo htmlspecialchars($r['name']); ?></option>
        <?php endwhile; ?>
      </select>

      <label>Date</label>
      <input type="date" name="date" required>

      <label>Status</label>
      <select name="status" required>
        <option value="Present">Present</option>
        <option value="Absent">Absent</option>
      </select>

      <button type="submit">Submit</button>
    </form>

    <div class="link"><a href="dashboard.php">Back to Dashboard</a></div>
  </div>

<?php include 'footer.php'; ?>
</body>
</html>
