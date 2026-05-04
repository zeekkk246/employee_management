<?php require_once '../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pusat Laporan — EMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --maroon: #7B1D2F; --maroon-dark: #521525; --maroon-mid: #8E233A;
      --maroon-light: #B85572;
      --cream: #FDF8F3; --cream-mid: #F5ECE2; --cream-dark: #EEDED0;
      --cream-border: #E0CFBE; --white: #FFFFFF;
      --text-dark: #2B1510; --text-mid: #5A3525; --text-soft: #9A7060;
      --shadow-lg: 0 12px 40px rgba(82,21,37,0.15);
    }
    @keyframes pageIn {
      0% { opacity: 0; transform: scale(0.99) translateY(10px); }
      100% { opacity: 1; transform: scale(1) translateY(0); }
    }
    body { font-family:'Plus Jakarta Sans',sans-serif; background:var(--cream); color:var(--text-dark); min-height:100vh; animation: pageIn 1s cubic-bezier(0.23, 1, 0.32, 1); }
    .navbar { background:var(--maroon-dark); padding:0 36px; height:64px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:99; box-shadow:0 2px 20px rgba(82,21,37,0.40); }
    .brand { display:flex; align-items:center; gap:12px; }
    .brand-name { font-size:15px; font-weight:800; color:#FFFFFF; letter-spacing:-0.2px; }
    .nav-links { display:flex; gap:2px; }
    .nav-links a { padding:7px 16px; border-radius:8px; font-size:13px; font-weight:500; color:rgba(255,255,255,0.62); text-decoration:none; }
    .nav-links a.active { color:white; background:rgba(255,255,255,0.16); font-weight:600; }

    .page-hero { background:linear-gradient(135deg, var(--maroon-dark) 0%, var(--maroon) 55%, var(--maroon-light) 100%); padding:60px 0 120px; text-align:center; position:relative; overflow:hidden; }
    .hero-inner { max-width:800px; margin:0 auto; position:relative; z-index:1; }
    .hero-title { font-size:36px; font-weight:800; color:white; letter-spacing:-1px; }
    .hero-sub { color:rgba(255,255,255,0.7); font-size:15px; margin-top:10px; }

    .content-wrap { max-width:1100px; margin:-60px auto 0; padding:0 28px 60px; position:relative; z-index:10; }
    
    .hub-grid { display:grid; grid-template-columns:repeat(2, 1fr); gap:24px; }
    @media (min-width: 900px) { .hub-grid { grid-template-columns:repeat(4, 1fr); } }
    .hub-card { 
      background:var(--white); border:1px solid var(--cream-border); border-radius:32px; 
      padding:48px 32px; text-align:center; text-decoration:none; color:inherit; 
      transition:all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); box-shadow:var(--shadow-lg);
      display:flex; flex-direction:column; align-items:center;
    }
    .hub-card:hover { transform:translateY(-10px); border-color:var(--maroon-mid); box-shadow:0 20px 50px rgba(82,21,37,0.25); }
    
    .hub-icon { 
      width:80px; height:80px; border-radius:24px; background:var(--maroon-ghost); 
      display:flex; align-items:center; justify-content:center; font-size:36px; margin-bottom:24px;
      transition:all 0.3s;
    }
    .hub-card:nth-child(1) .hub-icon { background:rgba(219,234,254,0.6); color:#1D4ED8; }
    .hub-card:nth-child(2) .hub-icon { background:rgba(220,252,231,0.6); color:#15803D; }
    .hub-card:nth-child(3) .hub-icon { background:rgba(255,249,195,0.6); color:#854D0E; }
    .hub-card:nth-child(4) .hub-icon { background:rgba(243,232,255,0.6); color:#7E22CE; }
    
    .hub-name { font-size:20px; font-weight:800; color:var(--text-dark); margin-bottom:12px; }
    .hub-desc { font-size:13px; color:var(--text-soft); line-height:1.6; }
    
    .hub-btn { 
      margin-top:28px; padding:10px 24px; background:var(--cream-mid); border-radius:12px;
      font-size:13px; font-weight:700; color:var(--text-mid); transition:all 0.2s;
    }
    .hub-card:hover .hub-btn { background:var(--maroon-mid); color:white; }
    
    /* Access Lock CSS */
    .hub-card.locked { opacity:0.6; cursor:not-allowed; filter:grayscale(0.5); pointer-events:none; position:relative; }
    .lock-overlay { position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.05); display:flex; align-items:center; justify-content:center; flex-direction:column; gap:10px; z-index:20; }
    .lock-badge { background:var(--maroon-dark); color:white; font-size:10px; font-weight:800; padding:4px 10px; border-radius:20px; text-transform:uppercase; display:flex; align-items:center; gap:5px; }
  </style>
</head>
<body>
<div class="navbar">
  <div class="brand"><span class="brand-name">Employee Management System</span></div>
    <div class="nav-links">
      <?php 
        $role = $_SESSION['admin_role'];
        $allowed_logs = is_allowed($role, 'admin/logs.php');
        $navs = [
          ['url'=>'../index.php', 'path'=>'index.php', 'name'=>'Dashboard'],
          ['url'=>'../employee/index.php', 'path'=>'employee/index.php', 'name'=>'Employees'],
          ['url'=>'../department/index.php', 'path'=>'department/index.php', 'name'=>'Departments'],
          ['url'=>'../absensi/index.php', 'path'=>'absensi/index.php', 'name'=>'Attendance'],
          ['url'=>'../pengeluaran/index.php', 'path'=>'pengeluaran/index.php', 'name'=>'Expenses'],
          ['url'=>'index.php', 'path'=>'laporan/index.php', 'name'=>'Reports', 'active'=>true],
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

<div class="page-hero">
  <div class="hero-inner">
    <div class="hero-title">Pusat Laporan Perusahaan</div>
    <div class="hero-sub">Pilih jenis modul laporan yang ingin Anda tinjau atau kelola.</div>
  </div>
</div>

<div class="content-wrap">
  <div class="hub-grid">
    <?php
      $role = $_SESSION['admin_role'];
      $pages = [
        ['url'=>'gaji.php', 'icon'=>'💰', 'name'=>'Laporan Gaji', 'desc'=>'Analisa pengeluaran payroll dan histori pembayaran.'],
        ['url'=>'absensi.php', 'icon'=>'🗓️', 'name'=>'Laporan Absensi', 'desc'=>'Rekapitulasi kehadiran harian dan bulanan.'],
        ['url'=>'pengeluaran.php', 'icon'=>'💸', 'name'=>'Laporan Kas', 'desc'=>'Histori pengeluaran operasional kantor.'],
        ['url'=>'projects.php', 'icon'=>'🚀', 'name'=>'Laporan Proyek', 'desc'=>'Analisa penyelesaian proyek dan distribusi tim.']
      ];

      foreach ($pages as $p):
        $allowed = is_allowed($role, $p['url']);
    ?>
    <a href="<?= $allowed ? $p['url'] : '#' ?>" class="hub-card <?= !$allowed ? 'locked' : '' ?>">
      <?php if(!$allowed): ?>
        <div class="lock-overlay">
          <div class="lock-badge">🔒 Terkunci</div>
        </div>
      <?php endif; ?>
      <div class="hub-icon"><?= $p['icon'] ?></div>
      <div class="hub-name"><?= $p['name'] ?></div>
      <div class="hub-desc"><?= $p['desc'] ?></div>
      <div class="hub-btn"><?= $allowed ? 'Buka Laporan' : 'Akses Terbatas' ?></div>
    </a>
    <?php endforeach; ?>
  </div>
</div>
<?php include "../deadpool.php"; ?>
</body>
</html>