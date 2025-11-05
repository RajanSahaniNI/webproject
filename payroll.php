<?php
include 'config.php';
session_start();
if(!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$employees = $conn->query("SELECT * FROM employee");

function get_val($conn, $table, $emp_id) {
  $r = $conn->query("SELECT SUM(amount) as total FROM $table WHERE emp_id=$emp_id");
  $row = $r->fetch_assoc();
  return $row['total'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payroll Report | Payroll System</title>
  <link rel="stylesheet" href="testpay.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
  <!-- ---------- HEADER ---------- -->
  <header class="main-header">
    <div class="header-logo">Employee Payroll System</div>
     <nav >
        <a href="dashboard.php"> Home </a>
      </nav>
  </header>

  <!-- ---------- MAIN CONTENT ---------- -->
  <main>
    <div class="container">
      <h2>Payroll Report</h2>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Salary</th>
            <th>Allowances</th>
            <th>Deductions</th>
            <th>Net Pay</th>
          </tr>
        </thead>
        <tbody>
          <?php while($emp = $employees->fetch_assoc()): ?>
            <?php
              $allowances = get_val($conn, 'allowances', $emp['id']);
              $deductions = get_val($conn, 'deductions', $emp['id']);
              $net = $emp['salary'] + $allowances - $deductions;
            ?>
            <tr>
              <td><?php echo $emp['id']; ?></td>
              <td><?php echo htmlspecialchars($emp['name']); ?></td>
              <td><?php echo $emp['salary']; ?></td>
              <td><?php echo $allowances; ?></td>
              <td><?php echo $deductions; ?></td>
              <td><?php echo $net; ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <!-- ---------- CHART SECTION ---------- -->
    <div class="chart-section">
      <h3>Payroll Overview Chart</h3>
      <canvas id="payrollChart"></canvas>
    </div>
  </main>

  <!-- ---------- FOOTER ---------- -->
  <footer class="main-footer">
    <div>
      &copy; <?php echo date('Y'); ?> Employee Payroll System. All rights reserved. Developed by Rajan.
    </div>
  </footer>

  <!-- ---------- CHART SCRIPT ---------- -->
  <script>
    const ctx = document.getElementById('payrollChart').getContext('2d');
    const payrollChart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Employee 1', 'Employee 2', 'Employee 3'], // dynamic later
        datasets: [
          {
            label: 'Net Pay',
            data: [55000, 60000, 52000], // dynamic later
            backgroundColor: 'rgba(0, 224, 255, 0.6)',
            borderColor: '#00e0ff',
            borderWidth: 2,
            borderRadius: 8,
          },
          {
            label: 'Allowances',
            data: [3000, 5000, 2500],
            backgroundColor: 'rgba(79, 70, 229, 0.6)',
            borderColor: '#4f46e5',
            borderWidth: 2,
            borderRadius: 8,
          }
        ]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { labels: { color: '#fff' } },
          title: {
            display: true,
            text: 'Employee Payroll Summary',
            color: '#00e0ff',
            font: { size: 18, weight: 'bold' }
          }
        },
        scales: {
          x: {
            ticks: { color: '#ccc' },
            grid: { color: 'rgba(255,255,255,0.1)' }
          },
          y: {
            ticks: { color: '#ccc' },
            grid: { color: 'rgba(255,255,255,0.1)' }
          }
        }
      }
    });
  </script>
</body>
</html>
