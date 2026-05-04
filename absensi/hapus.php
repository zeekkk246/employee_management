<?php
require_once '../koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM absence WHERE absence_id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header("Location: index.php?msg=Data absensi berhasil dihapus.");
        exit;
    }
}
header("Location: index.php");
exit;
?>
