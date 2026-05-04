<?php
require_once '../koneksi.php';

$id = mysqli_real_escape_string($conn, $_GET['id']);

mysqli_query($conn, "DELETE FROM salary WHERE emp_id = '$id'");
mysqli_query($conn, "DELETE FROM absence WHERE emp_id = '$id'");
mysqli_query($conn, "DELETE FROM employee_tasks WHERE emp_id = '$id'");
mysqli_query($conn, "DELETE FROM project_assignments WHERE emp_id = '$id'");
mysqli_query($conn, "UPDATE admins SET emp_id = NULL WHERE emp_id = '$id'");
mysqli_query($conn, "DELETE FROM employee WHERE emp_id = '$id'");

header('Location: index.php');
exit;
?>