<?php require_once '../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Expenses Kantor — EMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --maroon: #7B1D2F; --maroon-dark: #521525; --maroon-mid: #8E233A;
      --maroon-light: #B85572; --maroon-ghost: rgba(123,29,47,0.07);
      --cream: #FDF8F3; --cream-mid: #F5ECE2; --cream-dark: #EEDED0; --cream-border: #E0CFBE;
      --white: #FFFFFF; --text-dark: #2B1510; --text-mid: #5A3525; --text-soft: #9A7060;
      --shadow-sm: 0 2px 8px rgba(82,21,37,0.10); --shadow-md: 0 6px 24px rgba(82,21,37,0.14);
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'Plus Jakarta Sans',sans-serif; background:var(--cream); color:var(--text-dark); min-height:100vh; }
    .navbar { background:var(--maroon-dark); padding:0 36px; height:64px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:99; }
    .brand-name { font-size:15px; font-weight:800; color:#FFFFFF; }
    .nav-links { display:flex; gap:2px; }
    .nav-links a { padding:7px 16px; border-radius:8px; font-size:13px; font-weight:500; color:rgba(255,255,255,0.62); text-decoration:none; }
    .nav-links a.active { color:white; background:rgba(255,255,255,0.16); }

    .page-hero { background:linear-gradient(135deg, var(--maroon-dark) 0%, var(--maroon) 55%, var(--maroon-light) 100%); padding:44px 0 80px; position:relative; overflow:hidden; }
    .hero-inner { max-width:1140px; margin:0 auto; padding:0 28px; position:relative; z-index:1; }
    .hero-title { font-size:28px; font-weight:800; color:white; letter-spacing:-0.6px; }
    .hero-sub { font-size:13px; color:rgba(255,255,255,0.6); margin-top:6px; }

    .content-wrap { max-width:1140px; margin:-48px auto 0; padding:0 28px 48px; position:relative; z-index:10; }
    .section-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; margin-top:28px; }
    .section-title { font-size:15px; font-weight:700; color:#FFFFFF; }

    .table-wrap { background:var(--white); border:1px solid var(--cream-border); border-radius:18px; overflow:hidden; margin-bottom:32px; box-shadow:var(--shadow-md); }
    table { width:100%; border-collapse:collapse; }
    thead tr { background:linear-gradient(90deg, var(--maroon-dark), var(--maroon-mid)); }
    th { padding:13px 18px; text-align:left; font-size:10.5px; font-weight:700; color:rgba(255,255,255,0.82); text-transform:uppercase; }
    td { padding:14px 18px; font-size:13px; color:var(--text-mid); border-bottom:1px solid var(--cream-mid); }
    
    .btn-action { padding:9px 20px; border-radius:10px; font-size:13px; font-weight:700; text-decoration:none; border:none; cursor:pointer; font-family:inherit; }
    .btn-primary { background:linear-gradient(135deg, var(--maroon-mid), var(--maroon-dark)); color:white; }
    .btn-add { background:white; color:var(--maroon-mid); box-shadow:0 4px 12px rgba(0,0,0,0.1); }
  </style>
</head>
<body>
<div class="navbar">
  <div class="brand-name">Employee Management System</div>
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
    <div class="hero-title">Reports Pengeluaran Kantor</div>
    <div class="hero-sub">Daftar biaya operasional dan kebutuhan aset perusahaan.</div>
  </div>
</div>

<div class="content-wrap">
  <div class="section-header" style="margin-top:0;">
    <div class="section-title">Semua Riwayat Expenses</div>
    <a href="tambah_pengeluaran.php" class="btn-action btn-add">+ Catat Pengeluaran Baru</a>
  </div>

  <?php
    $res = mysqli_query($conn, "SELECT * FROM office_expenses ORDER BY expense_date DESC, expense_id DESC");
    $grouped = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $grouped[$row['expense_date']][] = $row;
    }

    if (empty($grouped)): ?>
      <div class="table-wrap" style="padding:40px; text-align:center; color:var(--text-soft);">Not Yet ada data pengeluaran yang dicatat.</div>
    <?php else: 
      $grand_total = 0;
      foreach ($grouped as $date => $items):
        $date_total = 0;
    ?>
        <div style="margin-bottom:12px; margin-top:24px; display:flex; align-items:center; gap:12px;">
          <div style="padding:6px 16px; background:var(--maroon-mid); color:white; border-radius:30px; font-size:12px; font-weight:800; shadow:var(--shadow-sm);">
            💵 Pengeluaran: <?= date('d M Y', strtotime($date)) ?>
          </div>
          <div style="flex:1; height:1px; background:var(--cream-border);"></div>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>Kategori</th><th>Name Barang/Kebutuhan</th><th>Catatan</th><th>Amount Biaya</th></tr>
            </thead>
            <tbody>
              <?php foreach ($items as $row): 
                $date_total += $row['amount'];
                $grand_total += $row['amount'];
              ?>
                <tr>
                  <td style="font-weight:700; color:var(--maroon-mid);"><?= htmlspecialchars($row['category']) ?></td>
                  <td style="font-weight:600;"><?= htmlspecialchars($row['item_name']) ?></td>
                  <td style="color:var(--text-soft); font-size:12px;"><?= htmlspecialchars($row['note']) ?></td>
                  <td style="font-weight:800; color:#B91C1C;">Rp <?= number_format($row['amount'], 0, ',', '.') ?></td>
                </tr>
              <?php endforeach; ?>
              <tr style="background:var(--cream-mid);">
                <td colspan="3" style="text-align:right; font-weight:700;">Sub-total Hari Ini:</td>
                <td style="font-weight:800; color:var(--maroon-dark);">Rp <?= number_format($date_total, 0, ',', '.') ?></td>
              </tr>
            </tbody>
          </table>
        </div>
      <?php endforeach; ?>
      <div style="background:linear-gradient(135deg, var(--maroon-dark), var(--maroon-mid)); border-radius:24px; padding:32px; text-align:center; color:white; margin-top:40px;">
        <div style="font-size:14px; font-weight:600; opacity:0.8; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">Total Akumulasi Seluruh Expenses</div>
        <div style="font-size:42px; font-weight:800;">Rp <?= number_format($grand_total, 0, ',', '.') ?></div>
      </div>
    <?php endif; ?>
</div>
</body>
</html>
