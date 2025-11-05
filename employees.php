<?php
session_start();
include 'config.php';
include 'header.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

// Handle Add Employee (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
  $name = trim($_POST['name']);
  $department = trim($_POST['department']);
  $position = trim($_POST['position']);
  $salary = (float)$_POST['salary'];
  $join_date = $_POST['join_date'];

  $stmt = $conn->prepare("INSERT INTO employee (name, department, position, salary, join_date) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("sssds", $name, $department, $position, $salary, $join_date);
  $stmt->execute();
  $stmt->close();

  header("Location: employees.php");
  exit();
}

// Check if all employees are deleted — then reset ID to 1
$countResult = $conn->query("SELECT COUNT(*) AS total FROM employee");
$countRow = $countResult->fetch_assoc();
if ($countRow['total'] == 0) {
  $conn->query("ALTER TABLE employee AUTO_INCREMENT = 1");
}

// Fetch employees
$employees = $conn->query("SELECT * FROM employee ORDER BY id ASC");

include 'footer.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Employees | Payroll System</title>
  <link rel="stylesheet" href="combined_styles.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    /* Page-specific alignment tweaks so form and table appear equal-width and aligned */
    /* Ensure container layout remains the source of truth (from combined_styles.css) */
    .page-inner {
      width: 100%;
      max-width: 470px; /* match .container max-width */
      margin: 0 auto;
      display: flex;
      flex-direction: column;
      gap: 18px;
    }

    /* Make the add form use full available width and consistent spacing */
    .employee-form {
      width: 100%;
      display: flex;
      flex-direction: column;
      gap: 10px;
      margin: 0; /* handled by page-inner spacing */
    }
    .employee-form label {
      font-size: 13px;
      color: #bcd6e2;
      font-weight: 500;
    }
    .employee-form input[type="text"],
    .employee-form input[type="number"],
    .employee-form input[type="date"],
    .employee-form input,
    .employee-form select,
    .employee-form textarea {
      width: 100%;
      padding: 9px 10px;
      border-radius: 8px;
      border: 1px solid rgba(255,255,255,0.07);
      background: rgba(255,255,255,0.05);
      color: #fff;
      box-sizing: border-box;
    }

    /* Align the submit button with full width (or narrow if you prefer) */
    .employee-form .form-actions {
      display: flex;
      justify-content: flex-end; /* right aligned like before */
      gap: 8px;
      margin-top: 4px;
    }
    .employee-form button[type="submit"] {
      padding: 10px 14px;
      border-radius: 8px;
      border: none;
      cursor: pointer;
      background: linear-gradient(90deg,#0077b6,#00b4d8);
      color: #fff;
      font-weight: 600;
    }

    /* Table wrapper — keeps table width same as form (fills page-inner) */
    .table-wrapper {
      width: 100%;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .table-scroll {
      width: 100%;
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
    }
    .table-scroll table {
      width: 100%;
      border-collapse: collapse;
      margin: 0;
    }
    table th, table td {
      padding: 8px;
      text-align: center;
    }

    /* Make actions compact and visually aligned */
    .actions a { margin-right: 8px; color: #8fe8ff; text-decoration: none; }
    .actions a:hover { color: #fff; text-shadow: 0 0 6px #00b8ff; }

    /* Keep the "Back to Dashboard" link aligned with form/table */
    .link { text-align: center; margin-top: 8px; }
    .link a { color: #00b8ff; font-weight: 600; text-decoration: none; }

    /* Responsive: keep max width smaller on small screens and remove horizontal overflow */
    @media (max-width: 640px) {
      .page-inner { max-width: calc(100% - 36px); } /* matches container padding */
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="page-inner">
      <h2 style="margin-bottom:6px;">Employee List</h2>

      <!-- Add Employee Form (aligned to same width as table) -->
      <form method="POST" class="employee-form" style="margin-bottom:6px;">
        <input type="hidden" name="action" value="add">

        <label for="name">Name</label>
        <input id="name" name="name" required type="text">

        <label for="department">Department</label>
        <input id="department" name="department" type="text">

        <label for="position">Position</label>
        <input id="position" name="position" type="text">

        <label for="salary">Salary</label>
        <input id="salary" name="salary" type="number" step="0.01" min="0" required>

        <label for="join_date">Join Date</label>
        <input id="join_date" name="join_date" type="date" required>

        <div class="form-actions">
          <button type="submit">Add Employee</button>
        </div>
      </form>

      <!-- Employee Table (aligned to same width as form) -->
      <div class="table-wrapper">
        <div class="table-scroll">
          <table border="1" style="margin-top:0;">
            <thead>
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Dept</th>
                <th>Pos</th>
                <th>Salary</th>
                <th>Join Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
            <?php while($row = $employees->fetch_assoc()): ?>
              <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td style="text-align:left;"><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['department']); ?></td>
                <td><?php echo htmlspecialchars($row['position']); ?></td>
                <td><?php echo htmlspecialchars($row['salary']); ?></td>
                <td><?php echo htmlspecialchars($row['join_date']); ?></td>
                <td class="actions">
                  <a href="update_employee.php?id=<?php echo $row['id']; ?>">Edit</a> |
                  <a href="delete_employee.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this employee? This action cannot be undone.')">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="link"><a href="dashboard.php">Back to Dashboard</a></div>
    </div>
  </div>
</body>
</html>
