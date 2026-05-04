<?php require_once '../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Employee Data — EMS</title>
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
    .navbar { background:var(--maroon-dark); padding:0 48px; height:72px; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; z-index:100; box-shadow:0 2px 20px rgba(0,0,0,0.2); }
    .brand { display:flex; align-items:center; gap:12px; }
    .brand-mark { width:36px; height:36px; border-radius:10px; background:rgba(255,255,255,0.14); border:1px solid rgba(255,255,255,0.22); display:flex; align-items:center; justify-content:center; }
    .brand-mark span { color:white; font-weight:800; font-size:13px; }
    .brand-name { font-size:17px; font-weight:800; color:white; letter-spacing:-0.4px; }
    .nav-links { display:flex; gap:6px; }
    .nav-links a { padding:8px 18px; border-radius:10px; color:rgba(255,255,255,0.6); text-decoration:none; font-size:13px; font-weight:500; transition:0.3s; position:relative; }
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
    .name-cell { display:flex; flex-direction:column; gap:2px; }
    .name-text { font-weight:600; font-size:13px; color:var(--text-dark); line-height:1.3; }
    .name-email { font-size:11px; color:var(--text-mid); margin-top:1px; font-weight:500; }
    .badge { display:inline-block; padding:3px 11px; border-radius:20px; font-size:11px; font-weight:600; }
    .badge.active   { background:#DCFCE7; color:#15803D; border:1px solid #86EFAC; font-weight:700; }
    .badge.inactive { background:#FDF0F0; color:#B85050; border:1px solid #F0CECE; }
    .badge.resigned { background:var(--cream-dark); color:var(--text-soft); border:1px solid var(--cream-border); }
    .badge.dept     { background:rgba(123,29,47,0.08); color:var(--maroon); border:1px solid rgba(123,29,47,0.18); }
    .btn { display:inline-flex; align-items:center; padding:5px 13px; border-radius:8px; font-size:12px; font-weight:600; text-decoration:none; border:none; cursor:pointer; transition:all 0.17s; font-family:'Plus Jakarta Sans',sans-serif; }
    .btn-primary { background:linear-gradient(135deg, var(--maroon-mid), var(--maroon-dark)); color:white; padding:9px 22px; font-size:13px; box-shadow:0 3px 10px rgba(123,29,47,0.30); }
    .btn-primary:hover { box-shadow:0 5px 16px rgba(123,29,47,0.40); transform:translateY(-1px); }
    .btn-edit { background:var(--cream-mid); color:var(--text-mid); border:1px solid var(--cream-border); margin-right:5px; }
    .btn-edit:hover { background:var(--cream-dark); }
    .btn-del  { background:#FDF0F0; color:#B85050; border:1px solid #F0CECE; }
    .btn-del:hover { background:#F8E0E0; }
    .num-col { color:var(--text-muted); font-size:12px; font-weight:600; }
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
      <?php 
        $navs = [
          ['url'=>'../index.php', 'path'=>'index.php', 'name'=>'Dashboard'],
          ['url'=>'index.php', 'path'=>'employee/index.php', 'name'=>'Employees', 'active'=>true],
          ['url'=>'../department/index.php', 'path'=>'department/index.php', 'name'=>'Departments'],
          ['url'=>'../absensi/index.php', 'path'=>'absensi/index.php', 'name'=>'Attendance'],
          ['url'=>'../pengeluaran/index.php', 'path'=>'pengeluaran/index.php', 'name'=>'Expenses'],
          ['url'=>'../laporan/index.php', 'path'=>'laporan/index.php', 'name'=>'Reports'],
          ['url'=>'../projects/index.php', 'path'=>'projects/index.php', 'name'=>'Projects']
        ];
        foreach($navs as $n):
          $ok = is_allowed($role, $n['path']);
      ?>
        <a href="<?= $ok ? $n['url'] : '#' ?>" class="<?= ($n['active']??false) ? 'active' : '' ?> <?= !$ok ? 'nav-locked' : '' ?>" style="<?= !$ok ? 'opacity:0.4; cursor:not-allowed;' : '' ?>">
          <?= $n['name'] ?> <?= !$ok ? '🔒' : '' ?>
        </a>
      <?php endforeach; ?>
      
      <a href="<?= $allowed_logs ? '../admin/logs.php' : '#' ?>" class="<?= !$allowed_logs ? 'nav-locked' : '' ?>" style="<?= !$allowed_logs ? 'opacity:0.4; cursor:not-allowed;' : '' ?>">
        Logs <?= !$allowed_logs ? '🔒' : '' ?>
      </a>
    </div>
    <div style="display:flex; align-items:center; gap:20px; border-left:1px solid rgba(255,255,255,0.15); padding-left:24px; margin-left:10px;">
      <div style="text-align:right;">
        <div style="font-size:14px; font-weight:800; color:#FFFFFF; line-height:1; letter-spacing:-0.3px;"><?= $_SESSION['admin_name'] ?></div>
        <div style="margin-top:4px; display:flex; justify-content:flex-end;">
          <span style="font-size:9px; font-weight:800; text-transform:uppercase; padding:2px 8px; border-radius:6px; background:<?= (($_SESSION['admin_role'] ?? '') == 'admin' ? '#FFD9A0' : '#7B1D2F') ?>; color:<?= (($_SESSION['admin_role'] ?? '') == 'admin' ? '#7B1D2F' : '#FFFFFF') ?>; background:<?= (($_SESSION['admin_role'] ?? '') == 'admin' ? '#FFD9A0' : '#DCFCE7') ?>; color:<?= (($_SESSION['admin_role'] ?? '') == 'admin' ? '#7B1D2F' : '#15803D') ?>;">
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
    <div class="hero-title">Data Employees</div>
    <div class="hero-sub">Kelola seluruh data karyawan perusahaan.</div>
  </div>
</div>

<div class="content-wrap">
  <div class="section-header" style="align-items:center;">
    <div class="section-title" style="flex-shrink:0;">Semua Employees</div>
    <div style="display:flex; align-items:center; gap:12px;">
      <form method="GET" style="display:flex; align-items:center; gap:8px;">
        <input type="text" name="search_emp" placeholder="Cari nama karyawan..." value="<?= htmlspecialchars($_GET['search_emp'] ?? '') ?>" style="padding:9px 14px; border:1.5px solid var(--cream-border); border-radius:8px; font-size:13px; color:var(--text-dark); background:var(--white); outline:none;">
        <button type="submit" class="btn btn-primary" style="padding:9px 16px;">Search</button>
      </form>
      <?php 
        $can_add = is_allowed($role, 'employee/tambah.php');
      ?>
      <a href="<?= $can_add ? 'tambah.php' : '#' ?>" 
         class="btn btn-primary <?= !$can_add ? 'nav-locked' : '' ?>" 
         style="padding:9px 16px; <?= !$can_add ? 'opacity:0.5; cursor:not-allowed;' : '' ?>">
        + Tambah Karyawan <?= !$can_add ? '🔒' : '' ?>
      </a>
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>ID</th><th>Name Employees</th><th>Telepon</th><th>Departments</th><th>Position</th><th>Gaji Pokok</th><th>Tgl Masuk</th><th>Project Active</th><th>Status</th><th style="min-width:240px;">Action</th></tr>
      </thead>
      <tbody>
        <?php
          $search_emp = isset($_GET['search_emp']) ? mysqli_real_escape_string($conn, $_GET['search_emp']) : '';
          $where_clause = $search_emp ? "WHERE (e.emp_name LIKE '%$search_emp%' OR e.emp_id LIKE '%$search_emp%')" : "";
          
          $result = mysqli_query($conn, "
            SELECT e.*, d.dept_name, p.position_name, p.base_salary,
              (SELECT prj.project_name FROM project_assignments pa JOIN projects prj ON pa.project_id = prj.project_id WHERE pa.emp_id = e.emp_id AND prj.status != 'Finished' LIMIT 1) as active_project
            FROM employee e 
            LEFT JOIN department d ON e.dept_id = d.dept_id
            LEFT JOIN positions p ON e.position_id = p.position_id 
            $where_clause
            ORDER BY e.emp_name ASC
          ");
          while ($row = mysqli_fetch_assoc($result)):
        ?>
        <tr>
          <td class="num-col" style="color:var(--maroon-mid); font-weight:700;"><?= $row['emp_id'] ?></td>
          <td>
            <div class="name-cell">
              <div class="name-text"><?= $row['emp_name'] ?></div>
              <div class="name-email"><?= $row['email'] ?></div>
            </div>
          </td>

          <td style="color:var(--text-soft)"><?= $row['phone'] ?></td>
          <td><span class="badge dept"><?= $row['dept_name'] ?></span></td>
          <td style="color:var(--text-soft)"><?= $row['position_name'] ?></td>
          <td style="font-weight:600; color:var(--text-mid);">Rp <?= number_format($row['base_salary'] ?? 0, 0, ',', '.') ?></td>
          <td style="color:var(--text-soft)"><?= $row['hire_date'] ?></td>
          <td>
            <?php if($row['active_project']): ?>
              <span style="color:#0369A1; font-weight:700; font-size:11px;">🚀 <?= $row['active_project'] ?></span>
            <?php else: ?>
              <span style="color:#AAA; font-style:italic; font-size:10px;">None</span>
            <?php endif; ?>
          </td>
          <td><span class="badge <?= $row['status'] ?>"><?= $row['status'] ?></span></td>
          <td style="white-space:nowrap;">
            <div style="display:flex; gap:6px; align-items:center;">
              <a href="info.php?id=<?= $row['emp_id'] ?>" class="btn" style="background:#FFFFFF; border:1.5px solid var(--maroon-mid); color:var(--maroon-mid); box-shadow:var(--shadow-sm); padding:6px 12px;">Info</a>
              <?php if(is_allowed($role, 'employee/edit.php')): ?>
                <a href="edit.php?id=<?= $row['emp_id'] ?>" class="btn btn-edit" style="margin:0; padding:6px 12px;">Edit</a>
                <a href="hapus.php?id=<?= $row['emp_id'] ?>" class="btn btn-del" style="margin:0; padding:6px 12px;" onclick="return confirm('Are you sure you want to delete this employee?')">Delete</a>
              <?php endif; ?>
            </div>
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