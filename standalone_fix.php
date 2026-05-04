<?php
$conn = mysqli_connect('localhost', 'root', '', 'employee_management');
if (!$conn) die("Fail");

$p1 = password_hash('admin123', PASSWORD_DEFAULT);
$p2 = password_hash('hrd123', PASSWORD_DEFAULT);

mysqli_query($conn, "UPDATE admins SET password = '$p1' WHERE username = 'admin'");
mysqli_query($conn, "UPDATE admins SET password = '$p2' WHERE username IN ('hrd_maya', 'hrd_budi')");

echo "DONE. Admin hash: " . $p1;
?>
