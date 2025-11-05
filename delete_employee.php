<?php
session_start();
if(!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}
include 'config.php';

if (!isset($_GET['id'])) {
    header("Location: employees.php");
    exit();
}

$id = (int)$_GET['id'];

// Begin transaction to ensure consistency
$conn->begin_transaction();

try {
    // Delete related records (attendance, allowances, deductions)
    $stmt = $conn->prepare("DELETE FROM attendance WHERE emp_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM allowances WHERE emp_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM deductions WHERE emp_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // Finally delete from employee
    $stmt = $conn->prepare("DELETE FROM employee WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $affected = $stmt->affected_rows;
    $stmt->close();

    $conn->commit();

    if ($affected > 0) {
        header("Location: employees.php");
        exit();
    } else {
        throw new Exception("Employee not found or already deleted.");
    }
} catch (Exception $e) {
    $conn->rollback();
    echo "Error deleting employee: " . htmlspecialchars($e->getMessage());
    echo '<br><a href="employees.php">Back to list</a>';
}
?>
