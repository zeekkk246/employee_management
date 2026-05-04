<?php
require_once '../koneksi.php';

$role = $_SESSION['admin_role'];
if (!is_allowed($role, 'laporan/projects.php')) {
    header('Location: ../locked.php');
    exit;
}

$sql = "SELECT p.*, (SELECT COUNT(*) FROM project_assignments WHERE project_id = p.project_id) as team_count FROM projects p ORDER BY p.deadline ASC";
$result = mysqli_query($conn, $sql);

// Stats
$stats_sql = "SELECT 
    SUM(status = 'Planning') as plan,
    SUM(status = 'Ongoing') as active,
    SUM(status = 'Finished') as done,
    SUM(status = 'Overdue') as late
    FROM projects";
$stats = mysqli_fetch_assoc(mysqli_query($conn, $stats_sql));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Reports Proyek — EMS</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --maroon: #7B1D2F; --maroon-dark: #521525; --maroon-mid: #8E233A;
      --cream: #FDF8F3; --cream-dark: #EEDED0; --text-dark: #2B1510;
    }
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Plus Jakarta Sans', sans-serif; }
    body { background-color: var(--cream); color: var(--text-dark); min-height:100vh; }
    
    .navbar { background:var(--maroon-dark); padding:0 48px; height:72px; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; z-index:100; box-shadow:0 2px 20px rgba(0,0,0,0.2); }
    .brand-name { font-size:17px; font-weight:800; color:white; letter-spacing:-0.4px; }
    .nav-links { display:flex; gap:10px; }
    .nav-links a { padding:8px 16px; border-radius:8px; color:rgba(255,255,255,0.6); text-decoration:none; font-size:13px; font-weight:500; transition:0.3s; }
    .nav-links a:hover, .nav-links a.active { color:white; background:rgba(255,255,255,0.1); }
    
    .page-hero { background: linear-gradient(135deg, var(--maroon-dark) 0%, var(--maroon) 100%); padding:60px 0; color:white; }
    .hero-inner { max-width:1200px; margin:0 auto; padding:0 40px; }
    .hero-title { font-size:32px; font-weight:800; }
    
    .content { padding: 40px; max-width: 1200px; margin: -40px auto 0; }
    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
    .stat-card { background: white; padding: 25px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center; border-bottom: 4px solid #EEE; }
    .stat-num { font-size: 28px; font-weight: 800; color: var(--maroon-dark); }
    .stat-label { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #999; margin-top: 5px; }
    
    .table-card { background: white; border-radius: 24px; padding: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th { text-align: left; padding: 15px; background: #F9FAFB; font-size: 12px; font-weight: 800; text-transform: uppercase; color: #666; border-bottom: 2px solid #EEE; }
    td { padding: 18px 15px; border-bottom: 1px solid #F3F4F6; font-size: 14px; }
    
    .status-pill { padding: 4px 12px; border-radius: 100px; font-size: 10px; font-weight: 800; text-transform: uppercase; display: inline-block; }
    .pill-planning { background: #F3F4F6; color: #4B5563; }
    .pill-ongoing { background: #DBEAFE; color: #1E40AF; }
    .pill-finished { background: #D1FAE5; color: #065F46; }
    .pill-overdue { background: #FEE2E2; color: #B91C1C; }
  </style>
</head>
<body>
  <div class="navbar">
    <div class="brand"><span class="brand-name">Employee Management System</span></div>
    <div class="nav-links">
      <a href="../index.php">Dashboard</a>
      <a href="index.php" class="active">Reports</a>
      <a href="../projects/index.php">Projects</a>
      <a href="../logout.php" style="color:#FFB6C1;">Logout</a>
    </div>
  </div>

  <div class="page-hero">
    <div class="hero-inner">
      <div class="hero-title">Report Arsip Project</div>
      <p style="margin-top:10px; opacity:0.8;">Rekapitulasi status dan penyelesaian seluruh proyek perusahaan.</p>
    </div>
  </div>

  <div class="content">
    <div class="stats-grid">
      <div class="stat-card" style="border-color: #9CA3AF;"><div class="stat-num"><?= $stats['plan'] ?? 0 ?></div><div class="stat-label">Planning</div></div>
      <div class="stat-card" style="border-color: #3B82F6;"><div class="stat-num"><?= $stats['active'] ?? 0 ?></div><div class="stat-label">Sedang Jalan</div></div>
      <div class="stat-card" style="border-color: #10B981;"><div class="stat-num"><?= $stats['done'] ?? 0 ?></div><div class="stat-label">Selesai</div></div>
      <div class="stat-card" style="border-color: #EF4444;"><div class="stat-num"><?= $stats['late'] ?? 0 ?></div><div class="stat-label">Overdue</div></div>
    </div>

    <div class="table-card">
      <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2 style="font-size:18px; font-weight:800; color:var(--maroon-dark);">Data Arsip Project</h2>
        <div style="display:flex; gap:10px;">
          <a href="../projects/index.php" style="padding:10px 20px; background:white; color:var(--maroon); border:1.5px solid var(--maroon); border-radius:10px; font-weight:700; cursor:pointer; text-decoration:none; font-size:13px; display:flex; align-items:center; gap:8px;">
            📂 Kembali ke Project Hub
          </a>
          <button onclick="window.print()" style="padding:10px 20px; background:var(--maroon); color:white; border:none; border-radius:10px; font-weight:700; cursor:pointer;">Cetak Report</button>
        </div>
      </div>
      <table>
        <thead>
          <tr>
            <th>Project ID</th>
            <th>Name Proyek</th>
            <th>Status</th>
            <th>Team</th>
            <th>Deadline</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td style="font-weight:800; color:var(--maroon);"><?= $row['project_id'] ?></td>
              <td>
                <div style="font-weight:700;"><?= $row['project_name'] ?></div>
                <div style="font-size:12px; color:#999;"><?= substr($row['description'], 0, 50) ?>...</div>
              </td>
              <td><span class="status-pill pill-<?= strtolower($row['status']) ?>"><?= $row['status'] ?></span></td>
              <td><span style="font-weight:700;"><?= $row['team_count'] ?></span> Orang</td>
              <td><?= date('d M Y', strtotime($row['deadline'])) ?></td>
              <td><a href="../projects/detail.php?id=<?= $row['project_id'] ?>&from=laporan" style="padding:5px 14px; background:var(--maroon); color:white; border-radius:8px; font-weight:700; text-decoration:none; font-size:12px; display:inline-flex; align-items:center; gap:4px; transition:.15s;">Detail →</a></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
