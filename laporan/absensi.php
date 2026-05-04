<?php require_once '../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reports Absensi — EMS</title>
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
    body { font-family:'Plus Jakarta Sans',sans-serif; background:var(--cream); color:var(--text-dark); min-height:100vh; }
    .navbar { background:var(--maroon-dark); padding:0 36px; height:64px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:99; box-shadow:0 2px 20px rgba(82,21,37,0.40); }
    .brand { display:flex; align-items:center; gap:12px; }
    .brand-name { font-size:15px; font-weight:800; color:#FFFFFF; letter-spacing:-0.2px; }
    .nav-links { display:flex; gap:2px; }
    .nav-links a { padding:7px 16px; border-radius:8px; font-size:13px; font-weight:500; color:rgba(255,255,255,0.62); text-decoration:none; border:1px solid transparent; transition:all 0.18s; }
    .nav-links a:hover { color:white; background:rgba(255,255,255,0.10); }
    .nav-links a.active { color:white; background:rgba(255,255,255,0.16); border-color:rgba(255,255,255,0.24); font-weight:600; }

    .page-hero { background:linear-gradient(135deg, var(--maroon-dark) 0%, var(--maroon) 55%, var(--maroon-light) 100%); padding:44px 0 80px; position:relative; overflow:hidden; }
    .hero-inner { max-width:1140px; margin:0 auto; padding:0 28px; position:relative; z-index:1; }
    .hero-title { font-size:28px; font-weight:800; color:white; letter-spacing:-0.6px; }
    .hero-sub   { font-size:13px; color:var(--on-maroon-dim); margin-top:6px; }

    .content-wrap { max-width:1140px; margin:-48px auto 0; padding:0 28px 48px; position:relative; z-index:10; }
    .section-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; margin-top:28px; }
    .section-title { font-size:15px; font-weight:700; color:#FFFFFF; }
    .table-wrap { background:var(--white); border:1px solid var(--cream-border); border-radius:18px; overflow:hidden; margin-bottom:32px; box-shadow:var(--shadow-md); }
    table { width:100%; border-collapse:collapse; }
    thead tr { background:linear-gradient(90deg, var(--maroon-dark), var(--maroon-mid)); }
    th { padding:13px 18px; text-align:left; font-size:10.5px; font-weight:700; color:rgba(255,255,255,0.82); text-transform:uppercase; letter-spacing:0.7px; }
    td { padding:14px 18px; font-size:13px; color:var(--text-mid); border-bottom:1px solid var(--cream-mid); }
    tbody tr:hover td { background:var(--maroon-ghost); }

    .badge { display:inline-block; padding:3px 11px; border-radius:20px; font-size:11px; font-weight:600; }
    .badge.present { background:#DCFCE7; color:#15803D; border:1px solid #86EFAC; }
    .badge.sick { background:#FDF0F0; color:#B85050; border:1px solid #F0CECE; }
    .badge.permission { background:#DBEAFE; color:#1D4ED8; border:1px solid #93C5FD; }
    .badge.alpha { background:#F3E8FF; color:#7E22CE; border:1px solid #D8B4FE; }
    .badge.pending { background:#FEF9C3; color:#854D0E; border:1px solid #FDE68A; }
    .badge.approved { background:#DCFCE7; color:#15803D; border:1px solid #86EFAC; }

    .summary-cards { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:18px; }
    .sum-card { background:var(--white); border:1px solid var(--cream-border); border-radius:14px; padding:20px 22px; box-shadow:var(--shadow-sm); }
    .sum-label { font-size:10.5px; font-weight:700; color:var(--text-soft); text-transform:uppercase; letter-spacing:0.7px; margin-bottom:6px; }
    .sum-num { font-size:30px; font-weight:800; letter-spacing:-1px; line-height:1; }
    .sum-num.hadir { color:#15803D; } .sum-num.sakit { color:#B85050; } .sum-num.izin { color:#3A5FA8; } .sum-num.alpha { color:#6E42A8; }

    .filter-bar { background:var(--white); border:1px solid var(--cream-border); border-radius:14px; padding:16px 22px; display:flex; align-items:center; gap:14px; flex-wrap:wrap; margin-bottom:18px; box-shadow:var(--shadow-sm); }
    .filter-bar label { font-size:11px; font-weight:700; color:var(--text-mid); }
    .filter-bar input { padding:9px 14px; border:1.5px solid var(--cream-border); border-radius:8px; font-size:13px; outline:none; }
    .btn-filter { padding:9px 20px; border-radius:8px; font-size:13px; font-weight:700; background:linear-gradient(135deg, var(--maroon-mid), var(--maroon-dark)); color:white; border:none; cursor:pointer; }
    .btn-reset { padding:9px 16px; border-radius:8px; font-size:13px; font-weight:600; background:var(--cream-mid); color:var(--text-mid); border:1px solid var(--cream-border); text-decoration:none; }
    .num-col { color:var(--maroon-mid); font-weight:700; font-size:12px; }
  </style>
</head>
<body>
<div class="navbar">
  <div class="brand"><span class="brand-name">Employee Management System</span></div>
  <div class="nav-links">
    <a href="../index.php">Dashboard</a>
    <a href="../employee/index.php">Employees</a>
    <a href="../department/index.php">Departments</a>
    <a href="../absensi/index.php">Attendance</a>
    <a href="index.php" class="active">Reports</a>
  </div>
</div>

<div class="page-hero">
  <div class="hero-inner">
    <div class="hero-title">Reports Attendance</div>
    <div class="hero-sub">Ringkasan kehadiran karyawan secara harian dan bulanan.</div>
  </div>
</div>

<div class="content-wrap">
  <?php
    $tgl_dari = isset($_GET['tgl_dari']) && $_GET['tgl_dari'] !== '' ? $_GET['tgl_dari'] : date('Y-m-01');
    $tgl_sampai = isset($_GET['tgl_sampai']) && $_GET['tgl_sampai'] !== '' ? $_GET['tgl_sampai'] : date('Y-m-d');
    $tgl_dari_o = mysqli_real_escape_string($conn, $tgl_dari);
    $tgl_sampai_o = mysqli_real_escape_string($conn, $tgl_sampai);
    $sum = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(type='present') as hadir, SUM(type='sick') as sakit, SUM(type='permission') as izin, SUM(type='alpha') as alpha FROM absence WHERE absence_date BETWEEN '$tgl_dari_o' AND '$tgl_sampai_o'"));
  ?>

  <form method="GET" class="filter-bar">
    <label>Dari</label>
    <input type="date" name="tgl_dari" value="<?= $tgl_dari ?>">
    <label>Sampai</label>
    <input type="date" name="tgl_sampai" value="<?= $tgl_sampai ?>">
    <input type="text" name="search_abs" placeholder="Cari nama karyawan..." value="<?= htmlspecialchars($_GET['search_abs'] ?? '') ?>">
    <button type="submit" class="btn-filter">Search</button>
    <a href="absensi.php" class="btn-reset">Reset</a>
  </form>

  <div class="summary-cards">
    <div class="sum-card"><div class="sum-label">Present</div><div class="sum-num hadir"><?= $sum['hadir']??0 ?></div></div>
    <div class="sum-card"><div class="sum-label">Sick</div><div class="sum-num sakit"><?= $sum['sakit']??0 ?></div></div>
    <div class="sum-card"><div class="sum-label">Permission</div><div class="sum-num izin"><?= $sum['izin']??0 ?></div></div>
    <div class="sum-card"><div class="sum-label">Alpha</div><div class="sum-num alpha"><?= $sum['alpha']??0 ?></div></div>
  </div>

  <?php
    $search_abs = isset($_GET['search_abs']) ? mysqli_real_escape_string($conn, $_GET['search_abs']) : '';
    $where = "WHERE a.absence_date BETWEEN '$tgl_dari_o' AND '$tgl_sampai_o'";
    if ($search_abs) $where .= " AND e.emp_name LIKE '%$search_abs%'";
    
    $res = mysqli_query($conn, "SELECT a.*, e.emp_name, d.dept_name 
      FROM absence a JOIN employee e ON a.emp_id = e.emp_id 
      JOIN department d ON e.dept_id = d.dept_id 
      $where ORDER BY a.absence_date DESC");

    $grouped = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $grouped[$row['absence_date']][] = $row;
    }

    if (empty($grouped)): ?>
      <div class="table-wrap" style="padding:40px; text-align:center; color:var(--text-soft);">Data laporan tidak ditemukan.</div>
    <?php else: 
      foreach ($grouped as $date => $rows): ?>
        <div style="margin-bottom:12px; display:flex; align-items:center; gap:12px;">
          <div style="padding:6px 16px; background:var(--maroon-mid); color:white; border-radius:30px; font-size:12px; font-weight:800; box-shadow:var(--shadow-sm);">
            📅 Laporan Tanggal: <?= date('d M Y', strtotime($date)) ?>
          </div>
          <div style="flex:1; height:1px; background:var(--cream-border);"></div>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>ID</th><th>Name Employees</th><th>Departments</th><th>Kehadiran</th><th>Notes</th><th>Status</th></tr>
            </thead>
            <tbody>
              <?php foreach ($rows as $row): ?>
                <tr>
                  <td class="num-col"><?= $row['emp_id'] ?></td>
                  <td style="font-weight:600;"><?= $row['emp_name'] ?></td>
                  <td><?= $row['dept_name'] ?></td>
                  <td><span class="badge <?= $row['type'] ?>"><?= ucfirst($row['type']) ?></span></td>
                  <td style="color:var(--text-soft);"><?= $row['reason'] ?? '-' ?></td>
                  <td><span class="badge <?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endforeach; 
    endif; ?>
</div>
</body>
</html>
