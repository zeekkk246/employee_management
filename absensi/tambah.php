<?php
require_once '../koneksi.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $emp_id = $_POST['emp_id']; $absence_date = $_POST['absence_date'];
    $type = $_POST['type']; $reason = $_POST['reason'] ?? '';
    $status = ($type === 'present') ? 'approved' : 'pending';
    try {
        $stmt = $conn->prepare("INSERT INTO absence (emp_id, absence_date, type, reason, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $emp_id, $absence_date, $type, $reason, $status);
        if ($stmt->execute()) { header("Location: index.php?msg=Attendance berhasil dicatat."); exit; }
        else { $error = "Gagal mencatat absensi: " . $conn->error; }
    } catch (Exception $e) {
        if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
            $error = "Kesalahan: Karyawan ini sudah tercatat absen pada tanggal " . date('d M Y', strtotime($absence_date)) . "!";
        } else {
            $error = "Terjadi kesalahan: " . $e->getMessage();
        }
    }
}
$emp_result = mysqli_query($conn, "SELECT emp_id, emp_name FROM employee ORDER BY emp_name");
// If emp_id is pre-set via GET, fetch that employee's name for locked display
$locked_emp = null;
if (isset($_GET['emp_id']) && $_GET['emp_id'] !== '') {
    $safe_eid = mysqli_real_escape_string($conn, $_GET['emp_id']);
    $le_res   = mysqli_query($conn, "SELECT emp_id, emp_name FROM employee WHERE emp_id='$safe_eid' LIMIT 1");
    $locked_emp = mysqli_fetch_assoc($le_res);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Catat Absensi — EMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --maroon: #7B1D2F; --maroon-dark: #521525; --maroon-mid: #8E233A;
      --maroon-light: #B85572;
      --cream: #FDF8F3; --cream-mid: #F5ECE2; --cream-dark: #EEDED0;
      --cream-border: #E0CFBE; --white: #FFFFFF;
      --text-dark: #2B1510; --text-mid: #5A3525; --text-soft: #9A7060;
      --shadow-lg: 0 12px 40px rgba(82,21,37,0.20);
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'Plus Jakarta Sans',sans-serif; color:var(--text-dark); min-height:100vh; display:flex; flex-direction:column; }
    .navbar { background:var(--maroon-dark); padding:0 36px; height:64px; flex-shrink:0; display:flex; align-items:center; justify-content:space-between; box-shadow:0 2px 20px rgba(82,21,37,0.40); }
    .brand { display:flex; align-items:center; gap:12px; }
    .brand-mark { width:36px; height:36px; border-radius:10px; background:rgba(255,255,255,0.14); border:1px solid rgba(255,255,255,0.22); display:flex; align-items:center; justify-content:center; }
    .brand-mark span { color:white; font-weight:800; font-size:13px; }
    .brand-name { font-size:15px; font-weight:700; color:white; }
    .nav-back { display:flex; align-items:center; gap:6px; font-size:13px; font-weight:500; color:rgba(255,255,255,0.70); text-decoration:none; padding:7px 14px; border-radius:8px; border:1px solid rgba(255,255,255,0.18); transition:all 0.15s; }
    .nav-back:hover { color:white; background:rgba(255,255,255,0.12); }
    .nav-back svg { width:15px; height:15px; }
    .split-layout { display:flex; flex:1; min-height:calc(100vh - 64px); }
    .split-sidebar { width:38%; flex-shrink:0; background:linear-gradient(155deg, var(--maroon-dark) 0%, var(--maroon) 55%, var(--maroon-light) 100%); padding:52px 44px; position:relative; overflow:hidden; display:flex; flex-direction:column; justify-content:center; }
    .split-sidebar::before { content:''; position:absolute; border-radius:50%; width:380px; height:380px; bottom:-100px; right:-80px; background:rgba(255,255,255,0.06); }
    .split-sidebar::after  { content:''; position:absolute; border-radius:50%; width:160px; height:160px; top:40px; left:-50px; background:rgba(255,255,255,0.04); }
    .sidebar-icon { width:64px; height:64px; border-radius:18px; background:rgba(255,255,255,0.15); border:1px solid rgba(255,255,255,0.25); display:flex; align-items:center; justify-content:center; font-size:28px; margin-bottom:28px; position:relative; z-index:1; }
    .sidebar-title { font-size:22px; font-weight:800; color:white; letter-spacing:-0.5px; margin-bottom:10px; position:relative; z-index:1; }
    .sidebar-sub { font-size:13px; color:rgba(255,255,255,0.65); line-height:1.7; position:relative; z-index:1; }
    .sidebar-divider { height:1px; background:rgba(255,255,255,0.15); margin:32px 0; position:relative; z-index:1; }
    .tip-item { display:flex; align-items:flex-start; gap:10px; margin-bottom:14px; position:relative; z-index:1; }
    .tip-dot { width:6px; height:6px; border-radius:50%; background:rgba(255,255,255,0.5); flex-shrink:0; margin-top:5px; }
    .tip-text { font-size:12px; color:rgba(255,255,255,0.65); line-height:1.6; }
    .split-main { flex:1; background:var(--cream); padding:52px 48px; display:flex; align-items:flex-start; }
    .form-card { background:var(--white); border:1px solid var(--cream-border); border-radius:20px; padding:40px; width:100%; max-width:520px; box-shadow:var(--shadow-lg); }
    .form-card-title { font-size:17px; font-weight:800; color:var(--text-dark); margin-bottom:28px; padding-bottom:20px; border-bottom:1px solid var(--cream-dark); letter-spacing:-0.3px; }
    .form-group { margin-bottom:22px; }
    .form-group label { display:block; font-size:11px; font-weight:700; color:var(--text-mid); margin-bottom:8px; text-transform:uppercase; letter-spacing:0.6px; }
    .form-control { width:100%; padding:11px 15px; border:1.5px solid var(--cream-border); border-radius:10px; font-size:14px; font-family:'Plus Jakarta Sans',sans-serif; color:var(--text-dark); background:var(--cream-mid); outline:none; transition:all 0.2s; }
    .form-control:focus { border-color:var(--maroon-mid); background:var(--white); box-shadow:0 0 0 3px rgba(123,29,47,0.09); }
    .field-locked { width:100%; padding:11px 15px; border:1.5px solid var(--cream-border); border-radius:10px; font-size:14px; font-family:'Plus Jakarta Sans',sans-serif; color:var(--text-mid); background:#F0EBE6; display:flex; align-items:center; justify-content:space-between; user-select:none; }
    .lock-tag { font-size:10px; font-weight:700; padding:2px 8px; border-radius:6px; background:rgba(123,29,47,0.10); color:var(--maroon); letter-spacing:0.5px; text-transform:uppercase; }
    .btn-row { display:flex; justify-content:flex-end; gap:12px; margin-top:32px; padding-top:22px; border-top:1px solid var(--cream-dark); }
    .btn { padding:11px 24px; border-radius:10px; font-size:13px; font-weight:700; border:none; cursor:pointer; text-decoration:none; display:inline-flex; align-items:center; gap:6px; transition:all 0.18s; font-family:'Plus Jakarta Sans',sans-serif; }
    .btn-submit { background:linear-gradient(135deg, var(--maroon-mid), var(--maroon-dark)); color:white; box-shadow:0 3px 12px rgba(123,29,47,0.32); }
    .btn-submit:hover { box-shadow:0 5px 18px rgba(123,29,47,0.42); transform:translateY(-1px); }
    .btn-cancel { background:var(--cream-mid); color:var(--text-mid); border:1px solid var(--cream-border); }
    .btn-cancel:hover { background:var(--cream-dark); }
    .error { background:#FDF0F0; color:#B85050; border:1px solid #F0CECE; font-size:13px; padding:11px 15px; border-radius:10px; margin-bottom:20px; font-weight:500; }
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
    <div class="sidebar-icon">📅</div>
    <div class="sidebar-title">Catat Attendance</div>
    <div class="sidebar-sub">Rekam data kehadiran karyawan setiap hari secara akurat dan terorganisir.</div>
    <div class="sidebar-divider"></div>
    <div class="tip-item"><div class="tip-dot"></div><div class="tip-text">Status "Present" otomatis disetujui (Approved)</div></div>
    <div class="tip-item"><div class="tip-dot"></div><div class="tip-text">Status lainnya akan berstatus Pending menunggu persetujuan</div></div>
    <div class="tip-item"><div class="tip-dot"></div><div class="tip-text">Isi keterangan/alasan untuk ketidakhadiran</div></div>
  </div>
  <div class="split-main">
    <div class="form-card">
      <div class="form-card-title">Form Pencatatan Attendance</div>
      <?php if(isset($error)): ?><div class="error"><?= $error ?></div><?php endif; ?>
      <form method="POST">
        <div class="form-group">
          <label>Employees</label>
          <?php if ($locked_emp): ?>
            <!-- LOCKED: came from "Lainnya" button with a specific employee -->
            <div class="field-locked">
              <span style="font-weight:600;"><?= htmlspecialchars($locked_emp['emp_name']) ?></span>
              <span class="lock-tag">🔒 Terkunci</span>
            </div>
            <input type="hidden" name="emp_id" value="<?= htmlspecialchars($locked_emp['emp_id']) ?>">
            <div style="margin-top:6px;font-size:11px;color:var(--text-soft);">Name karyawan tidak dapat diubah karena sudah dipilih dari daftar absensi.</div>
          <?php else: ?>
            <!-- FREE: normal add attendance form -->
            <select name="emp_id" class="form-control" required>
              <option value="">-- Pilih Karyawan --</option>
              <?php while($e = mysqli_fetch_assoc($emp_result)): ?>
                <option value="<?= $e['emp_id'] ?>"><?= htmlspecialchars($e['emp_name']) ?></option>
              <?php endwhile; ?>
            </select>
          <?php endif; ?>
        </div>
        <div class="form-group">
          <label>Date</label>
          <?php if ($locked_emp): ?>
            <div class="field-locked">
              <span style="font-weight:600;"><?= date('d F Y') ?></span>
              <span class="lock-tag">🔒 Terkunci</span>
            </div>
            <input type="hidden" name="absence_date" value="<?= date('Y-m-d') ?>">
            <div style="margin-top:6px;font-size:11px;color:var(--text-soft);">Date otomatis diisi hari ini dan tidak dapat diubah.</div>
          <?php else: ?>
            <input type="date" name="absence_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
          <?php endif; ?>
        </div>
        <div class="form-group">
          <label>Status Kehadiran</label>
          <select name="type" class="form-control" required>
            <option value="present">Present (Present)</option>
            <option value="sick">Sick (Sick)</option>
            <option value="permission">Permission (Permission)</option>
            <option value="alpha">Tanpa Keterangan (Alpha)</option>
          </select>
        </div>
        <div class="form-group">
          <label>Notes / Alasan <span style="font-weight:400;color:var(--text-soft);text-transform:none;letter-spacing:0">(Opsional)</span></label>
          <input type="text" name="reason" class="form-control" placeholder="Tulis alasan jika tidak hadir...">
        </div>
        <div class="btn-row">
          <a href="index.php" class="btn btn-cancel">Cancel</a>
          <button type="submit" class="btn btn-submit">Save Data</button>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
