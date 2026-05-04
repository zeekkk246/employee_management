<?php require_once '../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reports Gaji — EMS</title>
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
    .total-row td { font-weight:700; background:linear-gradient(90deg, var(--maroon-dark), var(--maroon-mid)) !important; color:white !important; }
    .salary-total { color:#FFD9A0; font-size:14px; font-weight:800; }

    .filter-bar { background:var(--white); border:1px solid var(--cream-border); border-radius:14px; padding:16px 22px; display:flex; align-items:center; gap:14px; flex-wrap:wrap; margin-bottom:18px; box-shadow:var(--shadow-sm); }
    .btn-filter { padding:9px 20px; border-radius:8px; font-size:13px; font-weight:700; background:linear-gradient(135deg, var(--maroon-mid), var(--maroon-dark)); color:white; border:none; cursor:pointer; font-family:'Plus Jakarta Sans',sans-serif; box-shadow:0 3px 10px rgba(123,29,47,0.30); text-decoration:none; display:inline-flex; align-items:center; }
    .num-col { color:var(--maroon-mid); font-weight:700; font-size:12px; }
    .salary-pos { font-weight:800; color:#15803D; }
    .salary-neg { font-weight:500; color:#B85050; }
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
    <div class="hero-title">Reports Gaji</div>
    <div class="hero-sub">Histori dan ringkasan pengeluaran gaji karyawan.</div>
  </div>
</div>

<div class="content-wrap">
  <div class="section-header" style="margin-top:0; align-items:center;">
    <div class="section-title" style="flex-shrink:0;">Data Laporan Gaji</div>
    <div style="display:flex; align-items:center; gap:12px;">
      <form method="GET" style="display:flex; align-items:center; gap:8px;">
        <input type="text" name="search_gaji" placeholder="Cari nama karyawan..." value="<?= htmlspecialchars($_GET['search_gaji'] ?? '') ?>" style="padding:9px 14px; border:1.5px solid var(--cream-border); border-radius:8px; font-size:13px; background:white; outline:none;">
        <button type="submit" class="btn-filter">Search</button>
      </form>
      <a href="tambah.php" class="btn-filter">+ Tambah Reports</a>
    </div>
  </div>
  <?php
    $search_gaji = isset($_GET['search_gaji']) ? mysqli_real_escape_string($conn, $_GET['search_gaji']) : '';
    $where_gaji = $search_gaji ? "WHERE e.emp_name LIKE '%$search_gaji%'" : "";
    $result = mysqli_query($conn, "SELECT s.*, e.emp_name, d.dept_name, p.position_name,
      p.base_salary,
      (p.base_salary + s.allowance - s.deduction) as total_gaji
      FROM salary s JOIN employee e ON s.emp_id = e.emp_id
      JOIN department d ON e.dept_id = d.dept_id
      JOIN positions p ON e.position_id = p.position_id 
      $where_gaji
      ORDER BY s.pay_date DESC");

    $grouped_salary = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $grouped_salary[$row['pay_date']][] = $row;
    }

    if (empty($grouped_salary)): ?>
      <div class="table-wrap" style="padding:40px; text-align:center; color:var(--text-soft);">Data laporan gaji tidak ditemukan.</div>
    <?php else: 
      $grand_total_overall = 0;
      foreach ($grouped_salary as $date => $rows): 
        $date_total = 0;
    ?>
        <div style="margin-bottom:12px; margin-top:24px; display:flex; align-items:center; gap:12px;">
          <div style="padding:6px 16px; background:var(--maroon-dark); color:white; border-radius:30px; font-size:12px; font-weight:800; box-shadow:var(--shadow-sm);">
            💰 Pembayaran Gaji: <?= date('d M Y', strtotime($date)) ?>
          </div>
          <div style="flex:1; height:1px; background:var(--cream-border);"></div>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>ID</th><th>Name Employees</th><th>Departments</th><th>Position</th><th>Gaji Pokok</th><th>Tunjangan</th><th>Potongan</th><th>Total Gaji</th></tr>
            </thead>
            <tbody>
              <?php foreach ($rows as $row): 
                $date_total += $row['total_gaji'];
                $grand_total_overall += $row['total_gaji'];
              ?>
                <tr>
                  <td class="num-col"><?= $row['emp_id'] ?></td>
                  <td style="font-weight:600;"><?= $row['emp_name'] ?></td>
                  <td><?= $row['dept_name'] ?></td>
                  <td><?= $row['position_name'] ?></td>
                  <td>Rp <?= number_format($row['base_salary'],0,',','.') ?></td>
                  <td>Rp <?= number_format($row['allowance'],0,',','.') ?></td>
                  <td class="salary-neg">Rp <?= number_format($row['deduction'],0,',','.') ?></td>
                  <td class="salary-pos">Rp <?= number_format($row['total_gaji'],0,',','.') ?></td>
                </tr>
              <?php endforeach; ?>
              <tr class="total-row">
                <td colspan="7" style="text-align:right;">Sub-total Pengeluaran (<?= date('d/m/Y', strtotime($date)) ?>):</td>
                <td class="salary-total">Rp <?= number_format($date_total,0,',','.') ?></td>
              </tr>
            </tbody>
          </table>
        </div>
      <?php endforeach; ?>
      
      <div style="background:var(--maroon-ghost); border:2px dashed var(--maroon-mid); border-radius:18px; padding:24px; text-align:center; margin-top:40px;">
        <div style="font-size:12px; font-weight:700; color:var(--maroon-mid); text-transform:uppercase; margin-bottom:8px;">Total Keseluruhan Pengeluaran Gaji</div>
        <div style="font-size:36px; font-weight:800; color:var(--maroon-dark);">Rp <?= number_format($grand_total_overall, 0, ',', '.') ?></div>
      </div>
    <?php endif; ?>
</div>
</body>
</html>
