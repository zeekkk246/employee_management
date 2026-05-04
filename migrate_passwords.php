<?php
require_once 'koneksi.php';
$pass1 = password_hash('admin123', PASSWORD_DEFAULT);
$pass2 = password_hash('hrd123', PASSWORD_DEFAULT);
mysqli_query($conn, "UPDATE admins SET password = '$pass1' WHERE username = 'admin'");
mysqli_query($conn, "UPDATE admins SET password = '$pass2' WHERE username IN ('hrd_maya', 'hrd_budi')");
echo "Passwords updated successfully.";
?>
