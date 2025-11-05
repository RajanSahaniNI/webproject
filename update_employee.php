<?php
session_start();
if(!isset($_SESSION['user_id'])) {
  header("Location: login.html");
  exit();
}
include 'config.php';

if (!isset($_GET['id']) && !isset($_POST['id'])) {
    header("Location: employees.php");
    exit();
}

$error = '';

// If form submitted, perform update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $name = trim($_POST['name']);
    $department = trim($_POST['department']);
    $position = trim($_POST['position']);
    $salary = (float)$_POST['salary'];
    $raw_date = trim($_POST['join_date']); // could be '' or '05-11-2025' or '2025-11-05'

    // Normalize date to YYYY-MM-DD (MySQL format)
    $join_date = null;
    if ($raw_date !== '') {
        // Try ISO first
        $dt = DateTime::createFromFormat('Y-m-d', $raw_date);
        if (!$dt) {
            // Try dd-mm-YYYY
            $dt = DateTime::createFromFormat('d-m-Y', $raw_date);
        }
        if ($dt) {
            $join_date = $dt->format('Y-m-d');
        } else {
            $error = "Invalid date format for Join Date. Use calendar picker or format DD-MM-YYYY / YYYY-MM-DD.";
        }
    } else {
        // If you want to allow NULL in DB, keep $join_date = null
        $join_date = null;
    }

    if (empty($error)) {
        $sql = "UPDATE employee SET name = ?, department = ?, position = ?, salary = ?, join_date = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            $error = "Prepare failed: " . $conn->error;
        } else {
            // bind types: s s s d s i  -> "sssdsi"
            // If $join_date is null and you want to set NULL, we must handle differently.
            // Here we bind string (if null, bind as NULL string — better to allow NULL in DB and use separate SQL)
            $stmt->bind_param("sssdsi", $name, $department, $position, $salary, $join_date, $id);

            if (!$stmt->execute()) {
                $error = "Error updating record: " . $stmt->error;
            } else {
                $stmt->close();
                header("Location: employees.php");
                exit();
            }
            $stmt->close();
        }
    }
}

// Fetch existing data
$id = (int)($_GET['id'] ?? $_POST['id']);
$stmt = $conn->prepare("SELECT id, name, department, position, salary, join_date FROM employee WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: employees.php");
    exit();
}

// Ensure join_date shows as YYYY-MM-DD for <input type="date">
$display_join_date = '';
if (!empty($row['join_date'])) {
    // Try Y-m-d first
    $d = DateTime::createFromFormat('Y-m-d', $row['join_date']);
    if ($d) {
        $display_join_date = $d->format('Y-m-d');
    } else {
        // Try dd-mm-YYYY stored as string
        $d2 = DateTime::createFromFormat('d-m-Y', $row['join_date']);
        if ($d2) $display_join_date = $d2->format('Y-m-d');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Update Employee</title>
  <link rel="stylesheet" href="testemployees.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    .error-box { color: #ff6b6b; margin-bottom: 12px; font-weight:600; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Update Employee</h2>

    <?php if (!empty($error)): ?>
      <div class="error-box"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post">
      <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">
      <label>Name</label>
      <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
      <label>Department</label>
      <input type="text" name="department" value="<?php echo htmlspecialchars($row['department']); ?>">
      <label>Position</label>
      <input type="text" name="position" value="<?php echo htmlspecialchars($row['position']); ?>">
      <label>Salary</label>
      <input type="number" step="0.01" name="salary" value="<?php echo htmlspecialchars($row['salary']); ?>" required>
      <label>Join Date</label>
      <input type="date" name="join_date" value="<?php echo htmlspecialchars($display_join_date); ?>">
      <button type="submit">Update Employee</button>
    </form>

    <div class="link"><a href="employees.php">Back to List</a></div>
  </div>
</body>
</html>
