<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'employee_management';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// 1. Session Timeout Logic (15 Minutes)
$timeout_duration = 900; // 15 minutes in seconds
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: /employee_management/login.php?msg=Session expired due to inactivity.");
    exit;
}
$_SESSION['last_activity'] = time();

require_once __DIR__ . '/functions.php';

// Determine if we are on login.php
$current_page_full = $_SERVER['PHP_SELF'];
$current_page = basename($current_page_full);

// Redirect to login if unauthenticated and not already on login.php
if (!defined('BYPASS_AUTH')) {
    if (!isset($_SESSION['admin_id']) && $current_page !== 'login.php') {
        $base_url = '/employee_management';
        header("Location: $base_url/login.php");
        exit;
    }

    // 2. Role-Based Access Control Check
    if (isset($_SESSION['admin_role']) && $current_page !== 'login.php' && $current_page !== 'logout.php') {
        if (!is_allowed($_SESSION['admin_role'], $current_page_full)) {
        // Aesthetic "Access Denied" / "Locked" Page
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
          <meta charset="UTF-8">
          <title>Akses Terkunci — EMS</title>
          <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap" rel="stylesheet">
          <style>
            :root { --maroon: #7B1D2F; --maroon-dark: #521525; --cream: #FDF8F3; --text: #2B1510; }
            body { margin:0; font-family:'Plus Jakarta Sans',sans-serif; background:var(--cream); height:100vh; display:flex; align-items:center; justify-content:center; overflow:hidden; }
            .lock-card { background:white; padding:60px 40px; border-radius:32px; border:1px solid #E0CFBE; box-shadow:0 24px 60px rgba(82,21,37,0.15); text-align:center; max-width:440px; width:90%; animation: slideIn 0.6s cubic-bezier(0.23, 1, 0.32, 1); }
            @keyframes slideIn { 0% { opacity:0; transform:translateY(30px) scale(0.95); } 100% { opacity:1; transform:translateY(0) scale(1); } }
            .lock-icon { width:100px; height:100px; background:rgba(123,29,47,0.07); border-radius:50%; margin:0 auto 30px; display:flex; align-items:center; justify-content:center; font-size:48px; border:1px solid rgba(123,29,47,0.15); position:relative; }
            .lock-icon::after { content:'🔒'; position:absolute; }
            .lock-title { font-size:24px; font-weight:800; color:var(--maroon-dark); margin-bottom:12px; letter-spacing:-0.5px; }
            .lock-sub { font-size:14px; color:#5A3525; line-height:1.6; margin-bottom:32px; font-weight:500; }
            .btn-back { display:inline-block; padding:14px 28px; background:linear-gradient(135deg, #7B1D2F, #521525); color:white; text-decoration:none; border-radius:12px; font-weight:700; font-size:14px; box-shadow:0 6px 20px rgba(123,29,47,0.3); transition:0.2s; }
            .btn-back:hover { transform:translateY(-2px); box-shadow:0 10px 25px rgba(123,29,47,0.4); }
          </style>
        </head>
        <body>
          <div class="lock-card">
            <div class="lock-icon"></div>
            <div class="lock-title">Akses Terkunci</div>
            <div class="lock-sub">Mohon maaf <b><?= $_SESSION['admin_name'] ?></b>, Anda tidak memiliki izin untuk mengakses halaman ini. Silakan hubungi Administrator.</div>
            <a href="/employee_management/index.php" class="btn-back">Back ke Dashboard</a>
          </div>
        </body>
        </html>
        <?php
        exit;
    }
}
}
?>