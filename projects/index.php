<?php
require_once '../koneksi.php';



$role = $_SESSION['admin_role'];
if (!is_allowed($role, 'projects/index.php')) {
    header('Location: ../locked.php');
    exit;
}

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$where = $search ? "WHERE (project_name LIKE '%$search%' OR project_id LIKE '%$search%')" : "";

$sql = "SELECT * FROM projects $where ORDER BY deadline ASC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Manajemen Project — EMS</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --maroon: #7B1D2F; --maroon-dark: #521525; --maroon-mid: #8E233A;
      --maroon-light: #B85572;
      --cream: #FDF8F3; --cream-dark: #EEDED0; --text-dark: #2B1510;
    }
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Plus Jakarta Sans', sans-serif; }
    body { background-color: var(--cream); color: var(--text-dark); min-height:100vh; }
    
    .navbar { background:var(--maroon-dark); padding:0 64px; height:80px; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; z-index:100; box-shadow:0 4px 24px rgba(0,0,0,0.15); }
    .brand-name { font-size:18px; font-weight:800; color:white; letter-spacing:-0.5px; }
    .nav-links { display:flex; gap:12px; }
    .nav-links a { padding:10px 20px; border-radius:12px; color:rgba(255,255,255,0.7); text-decoration:none; font-size:13.5px; font-weight:600; transition:0.3s; }
    .nav-links a:hover, .nav-links a.active { color:white; background:rgba(255,255,255,0.12); }
    
    .page-hero { background: linear-gradient(135deg, var(--maroon-dark) 0%, var(--maroon) 100%); padding:60px 40px; color:white; }
    .hero-title { font-size:32px; font-weight:800; }
    
    .content { padding:40px; max-width:1200px; margin:0 auto; }
    .project-grid { display:grid; grid-template-columns: repeat(auto-fill, minmax(380px, 1fr)); gap:25px; margin-top:30px; }
    
    .project-card { background:white; border-radius:24px; padding:30px; box-shadow:0 15px 45px rgba(82,21,37,0.06); border:1px solid #F0E6E6; transition: 0.3s; display:flex; flex-direction:column; }
    .project-card:hover { transform: translateY(-5px); box-shadow:0 20px 50px rgba(82,21,37,0.12); }
    
    .project-header { display:flex; flex-direction:column; gap:8px; margin-bottom:20px; }
    .project-name { font-size:20px; font-weight:800; color:var(--maroon-dark); line-height:1.2; letter-spacing:-0.5px; }
    
    .status-badge { align-self: flex-start; padding:4px 12px; border-radius:100px; font-size:9.5px; font-weight:800; text-transform:uppercase; letter-spacing:0.8px; }
    .status-ongoing { background:#DBEAFE; color:#1E40AF; }
    .status-overdue { background:#FEE2E2; color:#B91C1C; }
    .status-planning { background:#F3F4F6; color:#374151; }
    .status-finished { background:#D1FAE5; color:#065F46; }
    
    .project-desc { font-size:14px; color:#5A3525; line-height:1.6; margin-bottom:25px; opacity:0.8; height: 45px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
    
    .meta-box { background: #FDF8F3; border-radius:16px; padding:15px; margin-bottom:20px; display:flex; justify-content:space-between; align-items:center; }
    .meta-item { display:flex; flex-direction:column; gap:4px; }
    .meta-label { color:#9A7060; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; }
    .meta-val { font-weight:800; color:var(--maroon-dark); font-size:13px; }
    
    .team-section { border-top: 1px dashed #EEDED0; pt:20px; margin-top:20px; }
    .team-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; margin-top:15px; }
    .team-title { font-size:11px; font-weight:800; text-transform:uppercase; color:#9A7060; }
    .team-count { font-size:11px; font-weight:700; color:var(--maroon-light); background:rgba(184,85,114,0.1); padding:2px 8px; border-radius:6px; }
    
    .team-stack { display:flex; flex-wrap:wrap; gap:8px; }
    .team-pill { display:flex; align-items:center; gap:6px; background:#F9FAFB; padding:4px 10px; border-radius:8px; border:1px solid #F3F4F6; }
    .team-avatar { width:20px; height:20px; border-radius:6px; background:var(--maroon); color:white; display:flex; align-items:center; justify-content:center; font-size:9px; font-weight:800; }
    .team-name { font-size:12px; font-weight:600; color:#374151; }
    .no-team { font-size:12px; font-style:italic; color:#AAA; }
  </style>
</head>
<body>
  <div class="navbar">
    <div class="brand"><span class="brand-name">Employee Management System</span></div>
    <div class="nav-links">
      <a href="../index.php">Dashboard</a>
      <a href="../employee/index.php">Employees</a>
      <a href="../absensi/index.php">Attendance</a>
      <a href="index.php" class="active">Projects</a>
      <a href="../logout.php" style="color:#FFB6C1;">Logout</a>
    </div>
  </div>

  <div class="page-hero">
    <div class="hero-title">Project Hub</div>
    <p style="margin-top:10px; opacity:0.8;">Manajemen penugasan dan monitoring deadline proyek strategis.</p>
  </div>

  <div class="content">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
      <form method="GET" style="display:flex; gap:10px; flex:1; max-width:400px;">
        <input type="text" name="search" placeholder="Cari nama project..." value="<?= htmlspecialchars($search) ?>" 
               style="padding:10px 15px; border-radius:10px; border:1px solid #EEDED0; width:100%; outline:none;">
        <button type="submit" style="padding:10px 20px; border-radius:10px; background:var(--maroon); color:white; border:none; cursor:pointer; font-weight:700;">Search</button>
      </form>
      <div style="display:flex; gap:12px;">
        <a href="../laporan/projects.php" style="padding:12px 24px; border-radius:12px; background:white; color:var(--maroon); border:1.5px solid var(--maroon); text-decoration:none; font-weight:800; font-size:13px; transition:0.3s; display:flex; align-items:center; gap:8px;">
          📊 Lihat Laporan
        </a>
        <a href="tambah.php" style="padding:12px 24px; border-radius:12px; background:var(--maroon); color:white; text-decoration:none; font-weight:800; font-size:13px; box-shadow:0 4px 15px rgba(123,29,47,0.25); transition:0.3s;">
          + Tambah Project
        </a>
      </div>
    </div>
    <div class="project-grid">
      <?php while($p = mysqli_fetch_assoc($result)): 
        $pid = $p['project_id'];
        // Fetch full team details
        $team_sql = "SELECT e.emp_name, pa.role_in_project 
                    FROM project_assignments pa 
                    JOIN employee e ON pa.emp_id = e.emp_id 
                    WHERE pa.project_id = $pid";
        $team_res = mysqli_query($conn, $team_sql);
        $team_count = mysqli_num_rows($team_res);
        $status_class = 'status-' . strtolower($p['status']);
      ?>
      <div class="project-card">
        <div class="project-header">
           <div class="project-name"><?= $p['project_name'] ?></div>
           <span class="status-badge <?= $status_class ?>"><?= $p['status'] ?></span>
        </div>
        
        <div class="project-desc"><?= $p['description'] ?></div>
        
        <div class="meta-box">
          <div class="meta-item">
            <span class="meta-label">Deadline Date</span>
            <span class="meta-val" style="<?= $p['status']=='Overdue' ? 'color:#B91C1C;' : '' ?>">
                <?= date('d M Y', strtotime($p['deadline'])) ?>
            </span>
          </div>
          <div class="meta-item" style="align-items: flex-end;">
            <span class="meta-label">Sisa Time</span>
            <span class="meta-val">
               <?php 
                  $diff = strtotime($p['deadline']) - time();
                  $days = round($diff / (60 * 60 * 24));
                  if ($days > 0) echo $days . " Hari Lagi";
                  elseif ($days == 0) echo "Hari Ini";
                  else echo abs($days) . " Hari Terlewat";
               ?>
            </span>
          </div>
        </div>
        
        <div class="team-section">
          <div class="team-header">
            <span class="team-title">Tim Pelaksana</span>
            <span class="team-count"><?= $team_count ?> Anggota</span>
          </div>
          <div class="team-stack">
            <?php if($team_count > 0): ?>
              <?php while($t = mysqli_fetch_assoc($team_res)): 
                $init = strtoupper(substr($t['emp_name'], 0, 1));
              ?>
                <div class="team-pill" title="<?= $t['role_in_project'] ?>">
                  <div class="team-avatar"><?= $init ?></div>
                  <span class="team-name"><?= $t['emp_name'] ?></span>
                </div>
              <?php endwhile; ?>
            <?php else: ?>
              <span class="no-team">Not Yet ada tim yang ditugaskan</span>
            <?php endif; ?>
          </div>
        </div>
        <div style="margin-top:auto;padding-top:18px;">
          <a href="detail.php?id=<?= $pid ?>" style="display:block;text-align:center;padding:10px;border-radius:12px;background:linear-gradient(135deg,var(--maroon-mid),var(--maroon-dark));color:white;font-size:12.5px;font-weight:800;text-decoration:none;letter-spacing:.2px;transition:.2s;box-shadow:0 3px 10px rgba(123,29,47,.25);">
            Detail &amp; Edit →
          </a>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
<?php include "../deadpool.php"; ?>
</body>
</html>
