<?php require_once '../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Department Data — EMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --maroon: #7B1D2F; --maroon-dark: #521525; --maroon-mid: #8E233A;
      --maroon-light: #B85572; --maroon-ghost: rgba(123,29,47,0.07);
      --cream: #FDF8F3; --cream-mid: #F5ECE2; --cream-dark: #EEDED0;
      --cream-border: #E0CFBE; --white: #FFFFFF;
      --text-dark: #2B1510; --text-mid: #5A3525; --text-soft: #9A7060; --text-muted: #C0A898;
      --on-maroon-dim: rgba(255,255,255,0.58);
      --shadow-sm: 0 2px 8px rgba(82,21,37,0.10); --shadow-md: 0 6px 24px rgba(82,21,37,0.14);
      --shadow-lg: 0 12px 40px rgba(82,21,37,0.20);
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    @keyframes pageIn {
      0% { opacity: 0; transform: scale(0.99) translateY(10px); }
      100% { opacity: 1; transform: scale(1) translateY(0); }
    }
    body { font-family:'Plus Jakarta Sans',sans-serif; background:var(--cream); color:var(--text-dark); min-height:100vh; overflow-x:hidden; }
    .page-animate { animation: pageIn 1s cubic-bezier(0.23, 1, 0.32, 1); }
    .navbar { background:var(--maroon-dark); padding:0 36px; height:64px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:99; box-shadow:0 2px 20px rgba(82,21,37,0.40); }
    .brand { display:flex; align-items:center; gap:12px; }
    .brand-mark { width:36px; height:36px; border-radius:10px; background:rgba(255,255,255,0.14); border:1px solid rgba(255,255,255,0.22); display:flex; align-items:center; justify-content:center; }
    .brand-mark span { color:white; font-weight:800; font-size:13px; }
    .brand-name { font-size:15px; font-weight:700; color:white; }
    .nav-links { display:flex; gap:2px; }
    .nav-links a { padding:7px 16px; border-radius:8px; font-size:13px; font-weight:500; color:rgba(255,255,255,0.62); text-decoration:none; border:1px solid transparent; transition:all 0.18s; }
    .nav-links a:hover { color:white; background:rgba(255,255,255,0.10); }
    .nav-links a.active { color:white; background:rgba(255,255,255,0.16); border-color:rgba(255,255,255,0.24); font-weight:600; }
    .page-hero { background:linear-gradient(135deg, var(--maroon-dark) 0%, var(--maroon) 55%, var(--maroon-light) 100%); padding:44px 0 80px; position:relative; overflow:hidden; }
    .page-hero::before { content:''; position:absolute; border-radius:50%; width:460px; height:460px; top:-130px; right:-80px; background:rgba(255,255,255,0.05); }
    .page-hero::after  { content:''; position:absolute; border-radius:50%; width:200px; height:200px; bottom:-60px; left:32%; background:rgba(255,255,255,0.04); }
    .hero-inner { max-width:1140px; margin:0 auto; padding:0 28px; position:relative; z-index:1; }
    .hero-title { font-size:28px; font-weight:800; color:white; letter-spacing:-0.6px; }
    .hero-sub   { font-size:13px; color:var(--on-maroon-dim); margin-top:6px; }
    .content-wrap { max-width:1140px; margin:-48px auto 0; padding:0 28px 48px; position:relative; z-index:10; }
    .section-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; }
    .section-title { font-size:15px; font-weight:700; color:#FFFFFF; }
    .table-wrap { background:var(--white); border:1px solid var(--cream-border); border-radius:18px; box-shadow:var(--shadow-md); overflow-x: auto; }
    table { width:100%; min-width: 1100px; border-collapse:collapse; }
    thead tr { background:linear-gradient(90deg, var(--maroon-dark), var(--maroon-mid)); }
    th { padding:13px 18px; text-align:left; font-size:10.5px; font-weight:700; color:rgba(255,255,255,0.82); text-transform:uppercase; letter-spacing:0.7px; }
    td { padding:14px 18px; font-size:13px; color:var(--text-mid); border-bottom:1px solid var(--cream-mid); }
    tbody tr:last-child td { border-bottom:none; }
    tbody tr { transition:background 0.15s; }
    tbody tr:hover td { background:var(--maroon-ghost); }
    .count-badge { display:inline-flex; align-items:center; gap:5px; background:rgba(123,29,47,0.08); color:var(--maroon); border:1px solid rgba(123,29,47,0.18); border-radius:20px; padding:2px 10px; font-size:12px; font-weight:600; }
    .btn { display:inline-flex; align-items:center; padding:5px 13px; border-radius:8px; font-size:12px; font-weight:600; text-decoration:none; border:none; cursor:pointer; transition:all 0.17s; font-family:'Plus Jakarta Sans',sans-serif; }
    .btn-primary { background:linear-gradient(135deg, var(--maroon-mid), var(--maroon-dark)); color:white; padding:9px 22px; font-size:13px; box-shadow:0 3px 10px rgba(123,29,47,0.30); }
    .btn-primary:hover { box-shadow:0 5px 16px rgba(123,29,47,0.40); transform:translateY(-1px); }
    .btn-edit { background:var(--cream-mid); color:var(--text-mid); border:1px solid var(--cream-border); margin-right:5px; }
    .btn-edit:hover { background:var(--cream-dark); }
    .btn-del  { background:#FDF0F0; color:#B85050; border:1px solid #F0CECE; }
    .btn-del:hover { background:#F8E0E0; }
    .num-col { color:var(--text-muted); font-size:12px; font-weight:600; }
    .alert-msg { padding:14px 18px; border-radius:12px; font-size:13px; font-weight:600; margin-bottom:24px; display:flex; align-items:center; gap:10px; }
    .alert-err { background:#FDF0F0; color:#B85050; border:1px solid #F0CECE; }
    .alert-succ { background:#D1FAE5; color:#065F46; border:1px solid #A7F3D0; }
  </style>
</head>
<body class="page-animate">
<div class="navbar">
  <div class="brand">
    
    <span class="brand-name">Employee Management System</span>
  </div>
  <div style="display:flex; align-items:center; gap:24px;">
    <div class="nav-links">
      <?php 
        $role = $_SESSION['admin_role'];
        $allowed_logs = is_allowed($role, 'admin/logs.php');
      ?>
      <?php if(is_allowed($role, 'index.php')): ?><a href="../index.php">Dashboard</a><?php endif; ?>
      <?php if(is_allowed($role, 'employee/index.php')): ?><a href="../employee/index.php">Employees</a><?php endif; ?>
      <?php if(is_allowed($role, 'department/index.php')): ?><a href="index.php" class="active">Departments</a><?php endif; ?>
      <?php if(is_allowed($role, 'absensi/index.php')): ?><a href="../absensi/index.php">Attendance</a><?php endif; ?>
      <?php if(is_allowed($role, 'pengeluaran/index.php')): ?><a href="../pengeluaran/index.php">Expenses</a><?php endif; ?>
      <?php if(is_allowed($role, 'laporan/index.php')): ?><a href="../laporan/index.php">Reports</a><?php endif; ?>
      <?php if(is_allowed($role, 'projects/index.php')): ?><a href="../projects/index.php">Projects</a><?php endif; ?>
      
      <a href="<?= $allowed_logs ? '../admin/logs.php' : '#' ?>" class="<?= !$allowed_logs ? 'nav-locked' : '' ?>" style="<?= !$allowed_logs ? 'opacity:0.4; cursor:not-allowed;' : '' ?>">
        Logs <?= !$allowed_logs ? '🔒' : '' ?>
      </a>
    </div>
    <div style="display:flex; align-items:center; gap:20px; border-left:1px solid rgba(255,255,255,0.15); padding-left:24px; margin-left:10px;">
      <div style="text-align:right;">
        <div style="font-size:14px; font-weight:800; color:#FFFFFF; line-height:1; letter-spacing:-0.3px;"><?= $_SESSION['admin_name'] ?></div>
        <div style="margin-top:4px; display:flex; justify-content:flex-end;">
          <span style="font-size:9px; font-weight:800; text-transform:uppercase; padding:2px 8px; border-radius:6px; background:<?= (($_SESSION['admin_role'] ?? '') == 'admin' ? '#FFD9A0' : '#DCFCE7') ?>; color:<?= (($_SESSION['admin_role'] ?? '') == 'admin' ? '#7B1D2F' : '#15803D') ?>;">
            <?= strtoupper($_SESSION['admin_role'] ?? 'USER') ?>
          </span>
        </div>
      </div>
      <div style="width:38px; height:38px; border-radius:12px; background:rgba(255,255,255,0.14); border:1px solid rgba(255,255,255,0.25); display:flex; align-items:center; justify-content:center; color:white; font-weight:800; font-size:14px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
        <?php 
          $n = $_SESSION['admin_name'] ?? 'A';
          echo strtoupper(substr($n, 0, 1));
        ?>
      </div>
      <a href="../logout.php" title="Logout" style="width:34px; height:34px; border-radius:10px; background:rgba(184,85,114,0.15); color:#FFB6C1; display:flex; align-items:center; justify-content:center; text-decoration:none; transition:0.2s;">
        <svg style="width:18px; height:18px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
      </a>
    </div>
  </div>
</div>

<div class="page-hero">
  <div class="hero-inner">
    <div class="hero-title">Departments</div>
    <div class="hero-sub">Kelola informasi departemen perusahaan.</div>
  </div>
</div>

<div class="content-wrap">
  <?php if(isset($_GET['msg'])): ?>
    <?php if($_GET['msg'] === 'error_karyawan'): ?>
      <div class="alert-msg alert-err">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width:18px;height:18px;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        Departemen tidak bisa dihapus karena masih ada karyawan yang terkait!
      </div>
    <?php elseif($_GET['msg'] === 'deleted'): ?>
      <div class="alert-msg alert-succ">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width:18px;height:18px;"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        Departemen berhasil dihapus.
      </div>
    <?php elseif($_GET['msg'] === 'error_system'): ?>
      <div class="alert-msg alert-err">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width:18px;height:18px;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        Terjadi kesalahan sistem, departemen gagal dihapus.
      </div>
    <?php endif; ?>
  <?php endif; ?>

  <div class="section-header">
    <div class="section-title">Data Departments</div>
    <a href="tambah.php" class="btn btn-primary">+ Tambah Departments</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Name Departments</th><th>Location</th><th>Amount Employees</th><th>Created</th><th>Action</th></tr>
      </thead>
      <tbody>
        <?php
          $result = mysqli_query($conn, "SELECT d.*, COUNT(e.emp_id) as total_emp
            FROM department d LEFT JOIN employee e ON d.dept_id = e.dept_id
            GROUP BY d.dept_id ORDER BY d.dept_id");
          $no = 1;
          while ($row = mysqli_fetch_assoc($result)):
        ?>
        <tr>
          <td class="num-col"><?= str_pad($no++,2,'0',STR_PAD_LEFT) ?></td>
          <td style="font-weight:600;"><?= $row['dept_name'] ?></td>
          <td style="color:var(--text-soft);"><?= $row['dept_location'] ?></td>
          <td><span class="count-badge"><?= $row['total_emp'] ?> employees</span></td>
          <td style="color:var(--text-soft);"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
          <td>
            <a href="edit.php?id=<?= $row['dept_id'] ?>" class="btn btn-edit">Edit</a>
            <a href="hapus.php?id=<?= $row['dept_id'] ?>" class="btn btn-del" onclick="return confirm('Are you sure you want to delete this department?')">Delete</a>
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