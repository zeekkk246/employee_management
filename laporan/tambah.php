<?php
require_once '../koneksi.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $emp_id       = mysqli_real_escape_string($conn, $_POST['emp_id']);
    $pay_date     = mysqli_real_escape_string($conn, $_POST['pay_date']);
    $allowance    = floatval(str_replace('.', '', $_POST['allowance']));
    $deduction    = floatval(str_replace('.', '', $_POST['deduction']));
    
    // Force pay_date to be the 1st of the month
    $pay_date = date('Y-m-01', strtotime($pay_date));
    
    $sql = "INSERT INTO salary (emp_id, allowance, deduction, pay_date) VALUES ('$emp_id', '$allowance', '$deduction', '$pay_date')";
    try {
        if (mysqli_query($conn, $sql)) {
            require_once '../functions.php';
            log_activity($conn, $_SESSION['admin_id'], 'ADD_SALARY', 'Menambahkan laporan gaji untuk Emp ID: ' . $emp_id);
            header('Location: index.php');
            exit;
        } else {
            $error = "Gagal menyimpan laporan: " . mysqli_error($conn);
        }
    } catch (Exception $e) {
        $error = "Terjadi kesalahan: " . $e->getMessage();
    }
}

$employees = mysqli_query($conn, "SELECT emp_id, emp_name FROM employee ORDER BY emp_name ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Laporan Gaji — EMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --maroon: #7B1D2F; --maroon-dark: #521525; --maroon-mid: #8E233A;
      --maroon-light: #B85572;
      --cream: #FDF8F3; --cream-mid: #F5ECE2; --cream-dark: #EEDED0;
      --cream-border: #E0CFBE; --white: #FFFFFF;
      --text-dark: #2B1510; --text-mid: #5A3525; --text-soft: #9A7060;
      --shadow-sm: 0 4px 12px rgba(82,21,37,0.06);
      --shadow-lg: 0 16px 40px rgba(82,21,37,0.12);
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'Plus Jakarta Sans',sans-serif; background:var(--cream); color:var(--text-dark); min-height:100vh; }
    
    .navbar { background:var(--maroon-dark); padding:0 36px; height:64px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:99; box-shadow:0 2px 20px rgba(82,21,37,0.40); }
    .brand { display:flex; align-items:center; gap:12px; }
    .brand-mark { width:36px; height:36px; border-radius:10px; background:rgba(255,255,255,0.14); border:1px solid rgba(255,255,255,0.22); display:flex; align-items:center; justify-content:center; }
    .brand-mark span { color:white; font-weight:800; font-size:13px; }
    .brand-name { font-size:15px; font-weight:800; color:#FFFFFF; letter-spacing:-0.2px; }
    .nav-back { color:rgba(255,255,255,0.7); text-decoration:none; font-size:13px; font-weight:600; display:flex; align-items:center; gap:6px; transition:color 0.2s; }
    .nav-back:hover { color:white; }
    .nav-back svg { width:16px; height:16px; }

    .split-layout { display:flex; min-height:calc(100vh - 64px); }
    /* LEFT SIDEBAR — MAROON 50% */
    .split-sidebar { width:32%; background:linear-gradient(150deg, var(--maroon-dark) 0%, var(--maroon) 55%, var(--maroon-light) 100%); padding:52px 48px; color:white; position:relative; overflow:hidden; }
    .split-sidebar::before { content:''; position:absolute; width:400px; height:400px; background:rgba(255,255,255,0.03); border-radius:50%; top:-100px; left:-100px; }
    .sidebar-icon { width:56px; height:56px; background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.2); border-radius:16px; display:flex; align-items:center; justify-content:center; font-size:24px; margin-bottom:24px; position:relative; z-index:1; }
    .sidebar-title { font-size:28px; font-weight:800; line-height:1.2; letter-spacing:-0.5px; margin-bottom:12px; position:relative; z-index:1; }
    .sidebar-sub { font-size:14px; color:rgba(255,255,255,0.75); line-height:1.6; position:relative; z-index:1; }
    .sidebar-divider { height:1px; background:rgba(255,255,255,0.15); margin:32px 0; position:relative; z-index:1; }
    .tip-item { display:flex; align-items:flex-start; gap:12px; margin-bottom:16px; position:relative; z-index:1; }
    .tip-dot { width:6px; height:6px; border-radius:50%; background:var(--cream-mid); margin-top:6px; flex-shrink:0; }
    .tip-text { font-size:13px; color:rgba(255,255,255,0.85); line-height:1.5; font-weight:500; }

    /* RIGHT FORM — CREAM/WHITE 50% */
    .split-main { flex:1; background:var(--cream); padding:52px 48px; display:flex; align-items:flex-start; }
    .form-card { background:var(--white); border:1px solid var(--cream-border); border-radius:20px; padding:40px; width:100%; max-width:540px; box-shadow:var(--shadow-lg); }
    .form-card-title { font-size:17px; font-weight:800; color:var(--text-dark); margin-bottom:28px; padding-bottom:20px; border-bottom:1px solid var(--cream-dark); letter-spacing:-0.3px; }

    .form-group { margin-bottom:22px; }
    .form-group label { display:block; font-size:11px; font-weight:700; color:var(--text-mid); margin-bottom:8px; text-transform:uppercase; letter-spacing:0.6px; }
    .form-control { width:100%; padding:11px 15px; border:1.5px solid var(--cream-border); border-radius:10px; font-size:14px; font-family:'Plus Jakarta Sans',sans-serif; color:var(--text-dark); background:var(--cream-mid); outline:none; transition:all 0.2s; }
    .form-control:focus { border-color:var(--maroon-mid); background:var(--white); box-shadow:0 0 0 3px rgba(123,29,47,0.09); }
    .error { background:#FDF0F0; color:#B85050; border:1px solid #F0CECE; font-size:13px; padding:11px 15px; border-radius:10px; margin-bottom:20px; font-weight:600; }

    .btn-row { display:flex; justify-content:flex-end; gap:12px; margin-top:32px; padding-top:22px; border-top:1px solid var(--cream-dark); }
    .btn { padding:11px 24px; border-radius:10px; font-size:13px; font-weight:700; border:none; cursor:pointer; text-decoration:none; display:inline-flex; align-items:center; gap:6px; transition:all 0.18s; font-family:'Plus Jakarta Sans',sans-serif; }
    .btn-submit { background:linear-gradient(135deg, var(--maroon-mid), var(--maroon-dark)); color:white; box-shadow:0 3px 12px rgba(123,29,47,0.32); }
    .btn-submit:hover { box-shadow:0 5px 18px rgba(123,29,47,0.42); transform:translateY(-1px); }
    .btn-cancel { background:var(--cream-mid); color:var(--text-mid); border:1px solid var(--cream-border); }
    .btn-cancel:hover { background:var(--cream-dark); }
  </style>
</head>
<body>
<div class="navbar">
  <div class="brand"><span class="brand-name">Employee Management System</span></div>
  <div style="display:flex; align-items:center; gap:24px;">
    <a href="index.php" class="nav-back"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>Back</a>
    <div style="display:flex; align-items:center; gap:12px; border-left:1px solid rgba(255,255,255,0.2); padding-left:24px;">
      <div style="text-align:right;">
        <div style="font-size:13px; font-weight:700; color:#FFFFFF; line-height:1.2;"><?= $_SESSION['admin_name'] ?? 'Administrator' ?></div>
        <div style="font-size:11px; font-weight:600;"><a href="../logout.php" style="color:#FFD9A0; text-decoration:none;">Logout</a></div>
      </div>
      
    </div>
  </div>
</div>
<div class="split-layout">
  <div class="split-sidebar">
    <div class="sidebar-icon">🧾</div>
    <div class="sidebar-title">Catat<br>Reports Gaji</div>
    <div class="sidebar-sub">Mendata laporan pengeluaran gaji karyawan. Data akan dikalkulasikan otomatis ke dalam agregat bulanan dan statistik dashboard.</div>
    <div class="sidebar-divider"></div>
    <div class="tip-item"><div class="tip-dot"></div><div class="tip-text">Format uang diisi dalam angka murni (tanpa titik, atau sistem akan otomatis mengonversi).</div></div>
    <div class="tip-item"><div class="tip-dot"></div><div class="tip-text">Pilih tanggal pencatatan/pembayaran yang sesuai.</div></div>
  </div>
  <div class="split-main">
    <div class="form-card">
      <div class="form-card-title">Form Pencatatan Gaji Employees</div>
      <?php if(!empty($error)): ?><div class="error"><?= $error ?></div><?php endif; ?>
      <form method="POST">
        <div class="form-group">
          <label>Employees</label>
          <select name="emp_id" class="form-control" required>
            <option value="">-- Pilih Karyawan --</option>
            <?php while($e = mysqli_fetch_assoc($employees)): ?>
              <option value="<?= $e['emp_id'] ?>"><?= $e['emp_name'] ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Date Laporan (Otomatis diset tgl 1)</label>
          <input type="date" name="pay_date" class="form-control" value="<?= date('Y-m-01') ?>" required>
        </div>
        <div class="form-group">
          <label>Tunjangan (Allowance)</label>
          <input type="number" name="allowance" class="form-control" placeholder="Contoh: 1500000" value="0" min="0" required>
        </div>
        <div class="form-group">
          <label>Potongan (Deduction)</label>
          <input type="number" name="deduction" class="form-control" placeholder="Contoh: 100000" value="0" min="0" required>
        </div>

        <div class="btn-row">
          <a href="index.php" class="btn btn-cancel">Cancel</a>
          <button type="submit" class="btn btn-submit">Save Reports</button>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
