<?php
require_once '../koneksi.php';

$role = $_SESSION['admin_role'];
if (!is_allowed($role, 'pengeluaran/index.php')) {
    header('Location: ../locked.php');
    exit;
}

// Handle Add Expense for TODAY
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_expense'])) {
    $item     = mysqli_real_escape_string($conn, $_POST['item_name']);
    $amount   = mysqli_real_escape_string($conn, $_POST['amount']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $note     = mysqli_real_escape_string($conn, $_POST['note']);
    $date     = date('Y-m-d'); // Always Today
    
    $admin_id = intval($_SESSION['admin_id'] ?? 0);
    $sql = "INSERT INTO office_expenses (expense_date, item_name, amount, category, note, admin_id) VALUES ('$date', '$item', '$amount', '$category', '$note', " . ($admin_id > 0 ? $admin_id : 'NULL') . ")";
    if (mysqli_query($conn, $sql)) {
        header('Location: index.php?msg=Expenses hari ini berhasil dicatat.');
        exit;
    }
}

// Handle Delete
if (isset($_GET['del'])) {
    $id = mysqli_real_escape_string($conn, $_GET['del']);
    mysqli_query($conn, "DELETE FROM office_expenses WHERE expense_id='$id'");
    header('Location: index.php?msg=Data dihapus.');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Expenses Harian — EMS</title>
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
    
    .navbar { background:var(--maroon-dark); padding:0 36px; height:64px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:99; box-shadow:0 2px 20px rgba(82,21,37,0.40); }
    .brand-name { font-size:15px; font-weight:800; color:#FFFFFF; }
    .nav-links { display:flex; gap:2px; }
    .nav-links a { padding:7px 16px; border-radius:8px; font-size:13px; font-weight:500; color:rgba(255,255,255,0.62); text-decoration:none; }
    .nav-links a.active { color:white; background:rgba(255,255,255,0.16); font-weight:600; }

    .page-hero { background:linear-gradient(135deg, var(--maroon-dark) 0%, var(--maroon) 55%, var(--maroon-light) 100%); padding:44px 0 80px; position:relative; overflow:hidden; }
    .hero-inner { max-width:1140px; margin:0 auto; padding:0 28px; display:flex; justify-content:space-between; align-items:center; }
    .hero-title { font-size:28px; font-weight:800; color:white; letter-spacing:-0.6px; }
    .hero-sub { font-size:13px; color:rgba(255,255,255,0.6); margin-top:6px; }

    .content-wrap { max-width:1140px; margin:-48px auto 0; padding:0 28px 48px; position:relative; z-index:10; display:grid; grid-template-columns:380px 1fr; gap:24px; }
    
    .card { background:white; border:1px solid var(--cream-border); border-radius:18px; box-shadow:var(--shadow-md); padding:24px; }
    .card-title { font-size:16px; font-weight:800; color:var(--maroon-dark); margin-bottom:20px; display:flex; align-items:center; gap:8px; }

    .form-group { margin-bottom:16px; }
    .form-group label { display:block; font-size:11px; font-weight:700; color:var(--text-soft); margin-bottom:6px; text-transform:uppercase; }
    .form-control { width:100%; padding:10px 14px; border:1.5px solid var(--cream-border); border-radius:10px; font-size:13px; outline:none; background:var(--cream-mid); }
    .form-control:focus { border-color:var(--maroon-mid); background:white; }
    
    .btn { padding:10px 16px; border-radius:10px; font-size:13px; font-weight:700; border:none; cursor:pointer; font-family:inherit; transition:0.2s; }
    .btn-primary { background:linear-gradient(135deg, var(--maroon-mid), var(--maroon-dark)); color:white; width:100%; margin-top:10px; }
    .btn-del { background:#FDF0F0; color:#B85050; text-decoration:none; display:inline-block; padding:4px 10px; font-size:11px; border-radius:6px; border:1px solid #F0CECE; }

    table { width:100%; border-collapse:collapse; }
    th { padding:12px 16px; text-align:left; font-size:10px; font-weight:700; color:var(--text-soft); text-transform:uppercase; border-bottom:2px solid var(--cream-mid); }
    td { padding:14px 16px; font-size:13px; color:var(--text-mid); border-bottom:1px solid var(--cream-mid); }
    
    .total-today { margin-top:20px; padding:16px; background:var(--maroon-ghost); border-radius:12px; display:flex; justify-content:space-between; align-items:center; }
  </style>
</head>
<body>
<div class="navbar">
  <div class="brand-name">Employee Management System</div>
    <div class="nav-links">
      <?php 
        $role = $_SESSION['admin_role'];
        $allowed_logs = is_allowed($role, 'admin/logs.php');
        $navs = [
          ['url'=>'../index.php', 'path'=>'index.php', 'name'=>'Dashboard'],
          ['url'=>'../employee/index.php', 'path'=>'employee/index.php', 'name'=>'Employees'],
          ['url'=>'../department/index.php', 'path'=>'department/index.php', 'name'=>'Departments'],
          ['url'=>'../absensi/index.php', 'path'=>'absensi/index.php', 'name'=>'Attendance'],
          ['url'=>'index.php', 'path'=>'pengeluaran/index.php', 'name'=>'Expenses', 'active'=>true],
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
    <div>
      <div class="hero-title">Kas Pengeluaran Harian</div>
      <div class="hero-sub">Catat pengeluaran operasional hari ini: <?= date('d M Y') ?></div>
    </div>
  </div>
</div>

<div class="content-wrap">
  <!-- Left: Form -->
  <div>
    <div class="card">
      <div class="card-title">💸 Input Pengeluaran Baru</div>
      <form method="POST">
        <div class="form-group">
          <label>Kategori</label>
          <select name="category" class="form-control" required>
            <option value="Operational">Operational</option>
            <option value="Maintenance">Maintenance</option>
            <option value="Food">Food / Consumables</option>
            <option value="Others">Lain-lain</option>
          </select>
        </div>
        <div class="form-group">
          <label>Name Barang / Keperluan</label>
          <input type="text" name="item_name" class="form-control" placeholder="Contoh: Galon Air 3pcs" required>
        </div>
        <div class="form-group">
          <label>Amount (Rp)</label>
          <input type="number" name="amount" class="form-control" placeholder="Contoh: 60000" required>
        </div>
        <div class="form-group">
          <label>Catatan (Opsional)</label>
          <textarea name="note" class="form-control" rows="2" placeholder="Keterangan singkat..."></textarea>
        </div>
        <button type="submit" name="add_expense" class="btn btn-primary">Save Expenses</button>
      </form>
    </div>
  </div>

  <!-- Right: Today's List -->
  <div class="card">
    <div class="card-title">📋 Pengeluaran Hari Ini</div>
    <table>
      <thead>
        <tr><th>Kategori</th><th>Name Item</th><th>Amount</th></tr>
      </thead>
      <tbody>
        <?php
          $today = date('Y-m-d');
          $res = mysqli_query($conn, "SELECT * FROM office_expenses WHERE expense_date = '$today' ORDER BY expense_id DESC");
          $total_today = 0;
          if (mysqli_num_rows($res) == 0):
        ?>
          <tr><td colspan="3" style="text-align:center; padding:32px; color:var(--text-soft);">Not Yet ada pengeluaran hari ini.</td></tr>
        <?php else: while ($row = mysqli_fetch_assoc($res)): 
          $total_today += $row['amount'];
        ?>
          <tr>
            <td style="font-weight:700; color:var(--maroon-mid); font-size:11px;"><?= $row['category'] ?></td>
            <td style="font-weight:600;"><?= $row['item_name'] ?></td>
            <td style="font-weight:800; color:#B91C1C;">Rp <?= number_format($row['amount'], 0, ',', '.') ?></td>
          </tr>
        <?php endwhile; endif; ?>
      </tbody>
    </table>
    <div class="total-today">
      <div style="font-size:12px; font-weight:700; color:var(--text-soft);">TOTAL HARI INI:</div>
      <div style="font-size:20px; font-weight:800; color:var(--maroon-dark);">Rp <?= number_format($total_today, 0, ',', '.') ?></div>
    </div>
  </div>
</div>

<?php include "../deadpool.php"; ?>
</body>
</html>
