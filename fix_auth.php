<?php
require_once 'koneksi.php';
$p1 = password_hash('admin123', PASSWORD_DEFAULT);
$p2 = password_hash('hrd123', PASSWORD_DEFAULT);
$q1 = mysqli_query($conn, "UPDATE admins SET password = '$p1' WHERE username = 'admin'");
$q2 = mysqli_query($conn, "UPDATE admins SET password = '$p2' WHERE username IN ('hrd_maya', 'hrd_budi')");

if ($q1 && $q2) {
    echo "SUCCESS: Passwords updated.\n";
    $res = mysqli_query($conn, "SELECT username, password FROM admins");
    while($row = mysqli_fetch_assoc($res)) {
        echo "User: " . $row['username'] . " | Hash: " . substr($row['password'], 0, 10) . "...\n";
    }
} else {
    echo "ERROR: " . mysqli_error($conn);
}
?>
