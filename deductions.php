<?php
session_start();
include 'config.php';

// Check authentication
if (!isset($_SESSION['user_id'])) {
  header("Location: index.html");
  exit();
}

// Handle POST request: add deduction
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $emp_id = (int)$_POST['emp_id'];
  $description = trim($_POST['description']);
  $amount = (float)$_POST['amount'];

  if ($emp_id > 0 && $description !== '' && $amount >= 0) {
    // Use prepared statement for safety
    $stmt = $conn->prepare("INSERT INTO deductions (emp_id, description, amount) VALUES (?, ?, ?)");
    if ($stmt) {
      $stmt->bind_param("isd", $emp_id, $description, $amount);
      $stmt->execute();
      $stmt->close();

      // Set success flash message
      $_SESSION['flash_deduction'] = "Deduction added successfully!";
      header("Location: deductions.php"); // Prevent form resubmission
      exit();
    } else {
      $_SESSION['flash_deduction_error'] = "Database error. Please try again.";
      header("Location: deductions.php");
      exit();
    }
  } else {
    $_SESSION['flash_deduction_error'] = "Invalid input. Please fill all fields correctly.";
    header("Location: deductions.php");
    exit();
  }
}

// Fetch employees
$employees = $conn->query("SELECT id, name FROM employee ORDER BY name ASC");

include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Deductions | Payroll System</title>
  <link rel="stylesheet" href="combined_styles.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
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
  </style>
</head>
<body>
  <div class="container">
    <h2>Add Deduction</h2>

    <?php
      // ✅ Flash messages
      if (!empty($_SESSION['flash_deduction'])) {
        echo '<div class="flash">' . htmlspecialchars($_SESSION['flash_deduction']) . '</div>';
        unset($_SESSION['flash_deduction']);
      }
      if (!empty($_SESSION['flash_deduction_error'])) {
        echo '<div class="flash-error">' . htmlspecialchars($_SESSION['flash_deduction_error']) . '</div>';
        unset($_SESSION['flash_deduction_error']);
      }
    ?>

    <form method="POST">
      <label>Employee</label>
      <select name="emp_id" required>
        <?php while($r = $employees->fetch_assoc()): ?>
          <option value="<?php echo (int)$r['id']; ?>"><?php echo htmlspecialchars($r['name']); ?></option>
        <?php endwhile; ?>
      </select>

      <label>Description</label>
      <input name="description" required>

      <label>Amount</label>
      <input name="amount" type="number" min="0" step="0.01" required>

      <button type="submit">Add Deduction</button>
    </form>

    <div class="link"><a href="dashboard.php">Back to Dashboard</a></div>
  </div>

<?php include 'footer.php'; ?>
</body>
</html>
