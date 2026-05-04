<?php
require_once '../koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$result = mysqli_query($conn, "SELECT e.*, d.dept_name, p.position_name, p.base_salary 
  FROM employee e 
  JOIN department d ON e.dept_id = d.dept_id 
  JOIN positions p ON e.position_id = p.position_id 
  WHERE e.emp_id = '$id'");
$emp = mysqli_fetch_assoc($result);

if (!$emp) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Profil Karyawan — EMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --maroon: #7B1D2F; --maroon-dark: #521525; --maroon-mid: #8E233A;
      --cream: #FDF8F3; --cream-mid: #F5ECE2; --cream-dark: #EEDED0;
      --cream-border: #E0CFBE; --white: #FFFFFF;
      --text-dark: #2B1510; --text-mid: #5A3525; --text-soft: #9A7060;
      --shadow-lg: 0 12px 40px rgba(82,21,37,0.12);
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'Plus Jakarta Sans',sans-serif; background:var(--cream); color:var(--text-dark); min-height:100vh; animation: fadeIn 0.4s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    
    .navbar { background:var(--maroon-dark); padding:0 36px; height:64px; display:flex; align-items:center; color:white; }
    .content-wrap { max-width:900px; margin:40px auto; padding:0 20px; }
    
    .profile-card { background:white; border-radius:32px; overflow:hidden; box-shadow:var(--shadow-lg); display:flex; flex-direction:column; }
    .profile-header { background:linear-gradient(135deg, var(--maroon-dark), var(--maroon)); padding:40px; display:flex; align-items:center; gap:32px; color:white; }
    .profile-photo { width:140px; height:140px; border-radius:32px; object-fit:cover; border:4px solid rgba(255,255,255,0.2); background:var(--maroon-mid); }
    .profile-meta-main h1 { font-size:32px; font-weight:800; letter-spacing:-1px; }
    .profile-meta-main p { font-size:16px; opacity:0.8; font-weight:500; margin-top:4px; }
    
    .profile-body { padding:40px; display:grid; grid-template-columns:repeat(2, 1fr); gap:40px; }
    .info-section-title { font-size:12px; font-weight:800; color:var(--maroon-mid); text-transform:uppercase; letter-spacing:1px; margin-bottom:20px; border-bottom:1px solid var(--cream-mid); padding-bottom:8px; }
    .info-group { margin-bottom:16px; }
    .info-label { font-size:11px; font-weight:700; color:var(--text-soft); text-transform:uppercase; margin-bottom:4px; }
    .info-value { font-size:15px; font-weight:600; color:var(--text-dark); }
    
    .badge { display:inline-block; padding:4px 12px; border-radius:20px; font-size:11px; font-weight:700; background:var(--maroon-ghost); color:var(--maroon-mid); }
    .btn-back { display:inline-block; margin-top:20px; padding:12px 24px; background:var(--cream-mid); border-radius:12px; text-decoration:none; color:var(--text-mid); font-weight:700; font-size:14px; transition:0.2s; }
    .btn-back:hover { background:var(--cream-dark); }
  </style>
</head>
<body>
<div class="navbar"><div style="font-weight:800;">Profil Karyawan — Employee Management System</div></div>
<div class="content-wrap">
  <div class="profile-card">
    <div class="profile-header">
      <?php if($emp['photo']): ?>
        <img src="../uploads/employees/<?= $emp['photo'] ?>" class="profile-photo" alt="Photo">
      <?php else: ?>
        <div class="profile-photo" style="display:flex; align-items:center; justify-content:center; font-size:48px;">👤</div>
      <?php endif; ?>
      <div class="profile-meta-main">
        <h1><?= $emp['emp_name'] ?></h1>
        <p><?= $emp['position_name'] ?> • <?= $emp['dept_name'] ?></p>
        <div style="margin-top:16px; display:flex; gap:8px;">
          <span style="background:white; color:var(--maroon); padding:6px 14px; border-radius:10px; font-size:12px; font-weight:800; border:1px solid rgba(255,255,255,0.3); box-shadow:0 4px 12px rgba(0,0,0,0.1);">
            [ID : <?= $emp['emp_id'] ?>]
          </span>
          <span class="badge" style="background:#DCFCE7; color:#15803D; padding:6px 14px; border-radius:10px; font-size:12px;"><?= $emp['status'] ?></span>
        </div>
      </div>
    </div>
    
    <div class="profile-body">
      <div>
        <div class="info-section-title">Data Pribadi</div>
        <div class="info-group"><div class="info-label">Gender</div><div class="info-value"><?= $emp['gender'] == 'L' ? 'Male' : 'Female' ?></div></div>
        <div class="info-group"><div class="info-label">Birth Date</div><div class="info-value"><?= date('d F Y', strtotime($emp['birth_date'])) ?></div></div>
        <div class="info-group"><div class="info-label">Address</div><div class="info-value"><?= $emp['address'] ?></div></div>
        <div class="info-group"><div class="info-label">Email</div><div class="info-value"><?= $emp['email'] ?></div></div>
        <div class="info-group"><div class="info-label">Nomor HP</div><div class="info-value"><?= $emp['phone'] ?></div></div>
      </div>
      
      <div>
        <div class="info-section-title">Job Information</div>
        <div class="info-group"><div class="info-label">ID Employees</div><div class="info-value"><?= $emp['emp_id'] ?></div></div>
        <div class="info-group"><div class="info-label">Departments</div><div class="info-value"><?= $emp['dept_name'] ?></div></div>
        <div class="info-group"><div class="info-label">Position</div><div class="info-value"><?= $emp['position_name'] ?></div></div>
        <div class="info-group"><div class="info-label">Gaji Pokok</div><div class="info-value">Rp <?= number_format($emp['base_salary'], 0, ',', '.') ?></div></div>
        <div class="info-group"><div class="info-label">Hire Date</div><div class="info-value"><?= date('d M Y', strtotime($emp['hire_date'])) ?></div></div>
      </div>
    </div>
  </div>
  <a href="index.php" class="btn-back">← Kembali ke Daftar Employees</a>
</div>
</body>
</html>
