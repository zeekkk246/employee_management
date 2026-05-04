<?php
require_once 'koneksi.php';
$res = mysqli_query($conn, "SELECT TABLE_NAME, COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE REFERENCED_TABLE_SCHEMA = 'employee_management' AND REFERENCED_TABLE_NAME = 'department'");
while($row = mysqli_fetch_assoc($res)) { echo $row['TABLE_NAME'] . '.' . $row['COLUMN_NAME'] . "\n"; }
$res = mysqli_query($conn, "SELECT * FROM login_history WHERE ip_address IS NULL OR ip_address = ''");
echo "\nLogin empty IPs:\n";
while($row = mysqli_fetch_assoc($res)) { echo $row['id'] . "\n"; }
?>
