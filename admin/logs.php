<?php
require_once '../koneksi.php';
if ($_SESSION['admin_role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>System Logs — EMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --maroon: #7B1D2F; --maroon-dark: #521525; --maroon-mid: #8E233A;
      --cream: #FDF8F3; --cream-mid: #F5ECE2; --cream-border: #E0CFBE;
      --white: #FFFFFF; --text-dark: #2B1510; --shadow-md: 0 6px 24px rgba(82,21,37,0.14);
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'Plus Jakarta Sans',sans-serif; background:var(--cream); color:var(--text-dark); min-height:100vh; animation: pageIn 1s cubic-bezier(0.23, 1, 0.32, 1); }
    @keyframes pageIn { 0% { opacity:0; transform:scale(0.99) translateY(10px); } 100% { opacity:1; transform:scale(1) translateY(0); } }
    .navbar { background:var(--maroon-dark); padding:0 36px; height:64px; display:flex; align-items:center; justify-content:space-between; color:white; }
    .content-wrap { max-width:1140px; margin:40px auto; padding:0 28px; display:grid; grid-template-columns:1fr 1fr; gap:32px; }
    .card { background:white; border-radius:18px; border:1px solid var(--cream-border); box-shadow:var(--shadow-md); padding:24px; overflow:hidden; }
    .card-title { font-size:16px; font-weight:800; color:var(--maroon-dark); margin-bottom:20px; text-transform:uppercase; letter-spacing:1px; }
    table { width:100%; border-collapse:collapse; font-size:12px; }
    th { text-align:left; padding:12px; background:var(--maroon-ghost); color:var(--maroon-mid); border-bottom:2px solid var(--cream-mid); }
    td { padding:12px; border-bottom:1px solid var(--cream-mid); }
    .badge { display:inline-block; padding:2px 8px; border-radius:12px; font-size:10px; font-weight:700; background:var(--cream-dark); }
  </style>
</head>
<body class="page-animate">
<div class="navbar"><div style="font-weight:800;">EMS System Logs</div><a href="../index.php" style="color:white; text-decoration:none; font-weight:700; font-size:13px;">Dashboard →</a></div>
<div class="content-wrap">
  <!-- Login History -->
  <div class="card">
    <div class="card-title">🛡️ Login History</div>
    <table>
      <thead><tr><th>User</th><th>Time</th><th>IP Address</th></tr></thead>
      <tbody>
        <?php
          $login_sql = "SELECT h.*, a.full_name, a.role FROM login_history h JOIN admins a ON h.admin_id = a.admin_id ORDER BY h.login_time DESC LIMIT 50";
          $login_res = mysqli_query($conn, $login_sql);
          $role_display = ['admin'=>'Super Administrator', 'hr_specialist'=>'HR Specialist', 'hr_admin'=>'HR Admin'];
          while($row = mysqli_fetch_assoc($login_res)):
        ?>
          <tr>
            <td>
              <div style="font-weight:700;"><?= $row['full_name'] ?></div>
              <div style="font-size:10px; color:var(--maroon-mid); font-weight:600;"><?= $role_display[$row['role']] ?? $row['role'] ?></div>
            </td>
            <td><?= date('d/m/Y H:i', strtotime($row['login_time'])) ?></td>
            <td><span class="badge"><?= !empty($row['ip_address']) ? $row['ip_address'] : 'Unknown IP' ?></span></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <!-- Activity Log -->
  <div class="card">
    <div class="card-title">📝 Activity Log</div>
    <table>
      <thead><tr><th>Time</th><th>Aktivitas</th></tr></thead>
      <tbody>
        <?php
          $act_sql = "SELECT l.*, a.full_name, a.role FROM activity_log l JOIN admins a ON l.admin_id = a.admin_id ORDER BY l.created_at DESC LIMIT 50";
          $act_res = mysqli_query($conn, $act_sql);
          while($row = mysqli_fetch_assoc($act_res)):
        ?>
          <tr>
            <td style="white-space:nowrap;"><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
            <td>
              <div style="display:flex; align-items:center; gap:8px; margin-bottom:4px;">
                <span class="badge" style="background:var(--maroon-ghost); color:var(--maroon); border:1px solid rgba(123,29,47,0.1);"><?= $row['activity_type'] ?></span>
                <span style="font-size:11px; font-weight:700; color:var(--text-dark);"><?= $row['full_name'] ?></span>
                <span style="font-size:10px; color:var(--text-soft);">(<?= $role_display[$row['role']] ?? $row['role'] ?>)</span>
              </div>
              <div style="color:var(--text-soft); font-size:11px; line-height:1.4;"><?= $row['description'] ?></div>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include "../deadpool.php"; ?>
</body>
</html>
