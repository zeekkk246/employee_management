<?php
require_once '../koneksi.php';

$id = intval($_GET['id']);

// Check if any employees belong to this department
$check_emp = mysqli_query($conn, "SELECT COUNT(*) as count FROM employee WHERE dept_id = $id");
$emp_data = mysqli_fetch_assoc($check_emp);

if ($emp_data['count'] > 0) {
    // Department has employees, cannot delete
    header('Location: index.php?msg=error_karyawan');
    exit;
}

// Delete positions that belong to this department (since there are no employees, it's safe)
mysqli_query($conn, "DELETE FROM positions WHERE dept_id = $id");

// Safe to delete the department
if (mysqli_query($conn, "DELETE FROM department WHERE dept_id = $id")) {
    header('Location: index.php?msg=deleted');
} else {
    // Just in case there's another foreign key constraint
    header('Location: index.php?msg=error_system');
}
exit;
?>