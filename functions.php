<?php
function log_activity($conn, $admin_id, $type, $desc) {
    if (!$admin_id) return;
    $type = mysqli_real_escape_string($conn, $type);
    $desc = mysqli_real_escape_string($conn, $desc);
    mysqli_query($conn, "INSERT INTO activity_log (admin_id, activity_type, description) VALUES ('$admin_id', '$type', '$desc')");
}

function log_login($conn, $admin_id) {
    if (!$admin_id) return;
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    if ($ip === '::1') $ip = '127.0.0.1'; // Convert IPv6 localhost to IPv4 format for readability
    $ip = mysqli_real_escape_string($conn, $ip);
    $ua = mysqli_real_escape_string($conn, $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown');
    mysqli_query($conn, "INSERT INTO login_history (admin_id, login_time, ip_address, user_agent) VALUES ('$admin_id', NOW(), '$ip', '$ua')");
}

function format_time($mins) {
    if ($mins <= 0) return "Tepat Waktu";
    if ($mins < 60) return $mins . " Menit";
    $hrs = floor($mins / 60);
    $rem = $mins % 60;
    $out = $hrs . " Jam";
    if ($rem > 0) $out .= " " . $rem . " Menit";
    return $out;
}

function is_allowed($role, $page) {
    // Admin has full access
    if ($role === 'admin') return true;

    // Normalize path (remove base folder and leading slashes)
    // Convert to lowercase to be case-insensitive on Windows
    $page = str_replace('\\', '/', strtolower($page));
    $page = str_replace('/employee_management/', '', $page);

    // If it's the root directory or just a slash, treat as index.php
    if ($page === '' || $page === '/' || $page === 'employee_management' || $page === '/employee_management') {
        $page = 'index.php';
    }

    // Clean leading slash
    if (substr($page, 0, 1) === '/') $page = substr($page, 1);

    // Load permissions from database (role_permissions table)
    global $conn;
    $role_escaped = mysqli_real_escape_string($conn, $role);
    $page_escaped = mysqli_real_escape_string($conn, $page);
    $result = mysqli_query($conn,
        "SELECT perm_id FROM role_permissions
         WHERE role = '$role_escaped' AND page_path = '$page_escaped'
         LIMIT 1"
    );
    return ($result && mysqli_num_rows($result) > 0);
}
?>
