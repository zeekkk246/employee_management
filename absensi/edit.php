<?php
require_once '../koneksi.php';
if (!isset($_GET['id'])) { header("Location: index.php"); exit; }
$id = $_GET['id'];
$stmt = $conn->prepare("SELECT a.*, e.emp_name FROM absence a JOIN employee e ON a.emp_id = e.emp_id WHERE absence_id = ?");
$stmt->bind_param("i", $id); $stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
if (!$data) { header("Location: index.php"); exit; }
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type = $_POST['type']; $reason = $_POST['reason'] ?? ''; $status = $_POST['status'];
    $upd = $conn->prepare("UPDATE absence SET type=?, reason=?, status=? WHERE absence_id=?");
    $upd->bind_param("sssi", $type, $reason, $status, $id);
    if ($upd->execute()) { header("Location: index.php?msg=Data absensi berhasil diubah."); exit; }
    else { $error = "Error: " . $conn->error; }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Absensi — EMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --maroon: #7B1D2F; --maroon-dark: #521525; --maroon-mid: #8E233A;
      --maroon-light: #B85572; --maroon-pale: rgba(123,29,47,0.08);
      --cream: #FDF8F3; --cream-mid: #F5ECE2; --cream-dark: #EEDED0;
      --cream-border: #E0CFBE; --white: #FFFFFF;
      --text-dark: #2B1510; --text-mid: #5A3525; --text-soft: #9A7060;
      --shadow-md: 0 6px 24px rgba(82,21,37,0.14); --shadow-lg: 0 12px 40px rgba(82,21,37,0.20);
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'Plus Jakarta Sans',sans-serif; color:var(--text-dark); min-height:100vh; display:flex; flex-direction:column; }

    /* NAVBAR */
    .navbar { background:var(--maroon-dark); padding:0 36px; height:64px; flex-shrink:0;
      display:flex; align-items:center; justify-content:space-between;
      box-shadow:0 2px 20px rgba(82,21,37,0.40); }
    .brand { display:flex; align-items:center; gap:12px; }
    .brand-mark { width:36px; height:36px; border-radius:10px; background:rgba(255,255,255,0.14); border:1px solid rgba(255,255,255,0.22); display:flex; align-items:center; justify-content:center; }
    .brand-mark span { color:white; font-weight:800; font-size:13px; }
    .brand-name { font-size:15px; font-weight:700; color:white; }
    .nav-back { display:flex; align-items:center; gap:6px; font-size:13px; font-weight:500; color:rgba(255,255,255,0.70); text-decoration:none; padding:7px 14px; border-radius:8px; border:1px solid rgba(255,255,255,0.18); transition:all 0.15s; }
    .nav-back:hover { color:white; background:rgba(255,255,255,0.12); }
    .nav-back svg { width:15px; height:15px; }

    /* SPLIT LAYOUT */
    .split-layout { display:flex; flex:1; min-height:calc(100vh - 64px); }

    /* LEFT SIDEBAR — MAROON 50% */
    .split-sidebar {
      width:38%; flex-shrink:0;
      background:linear-gradient(155deg, var(--maroon-dark) 0%, var(--maroon) 55%, var(--maroon-light) 100%);
      padding:52px 44px; position:relative; overflow:hidden;
      display:flex; flex-direction:column; justify-content:center;
    }
    .split-sidebar::before { content:''; position:absolute; border-radius:50%; width:380px; height:380px; bottom:-100px; right:-80px; background:rgba(255,255,255,0.06); }
    .split-sidebar::after  { content:''; position:absolute; border-radius:50%; width:160px; height:160px; top:40px; left:-50px; background:rgba(255,255,255,0.04); }
    .sidebar-icon { width:64px; height:64px; border-radius:18px; background:rgba(255,255,255,0.15); border:1px solid rgba(255,255,255,0.25); display:flex; align-items:center; justify-content:center; font-size:28px; margin-bottom:28px; position:relative; z-index:1; }
    .sidebar-title { font-size:22px; font-weight:800; color:white; letter-spacing:-0.5px; margin-bottom:10px; position:relative; z-index:1; }
    .sidebar-sub { font-size:13px; color:rgba(255,255,255,0.65); line-height:1.7; position:relative; z-index:1; }
    .sidebar-divider { height:1px; background:rgba(255,255,255,0.15); margin:32px 0; position:relative; z-index:1; }
    .info-row { margin-bottom:20px; position:relative; z-index:1; }
    .info-row-label { font-size:10px; font-weight:700; color:rgba(255,255,255,0.50); text-transform:uppercase; letter-spacing:0.9px; margin-bottom:5px; }
    .info-row-value { font-size:15px; font-weight:700; color:white; }
    .info-row-value.date { font-size:13px; color:rgba(255,255,255,0.80); font-weight:500; }

    /* RIGHT FORM — CREAM/WHITE 50% */
    .split-main { flex:1; background:var(--cream); padding:52px 48px; display:flex; align-items:flex-start; }
    .form-card { background:var(--white); border:1px solid var(--cream-border); border-radius:20px; padding:40px; width:100%; max-width:520px; box-shadow:var(--shadow-lg); }
    .form-card-title { font-size:17px; font-weight:800; color:var(--text-dark); margin-bottom:28px; padding-bottom:20px; border-bottom:1px solid var(--cream-dark); letter-spacing:-0.3px; }

    .form-group { margin-bottom:22px; }
    .form-group label { display:block; font-size:11px; font-weight:700; color:var(--text-mid); margin-bottom:8px; text-transform:uppercase; letter-spacing:0.6px; }
    .form-control { width:100%; padding:11px 15px; border:1.5px solid var(--cream-border); border-radius:10px; font-size:14px; font-family:'Plus Jakarta Sans',sans-serif; color:var(--text-dark); background:var(--cream-mid); outline:none; transition:all 0.2s; }
    .form-control:focus { border-color:var(--maroon-mid); background:var(--white); box-shadow:0 0 0 3px rgba(123,29,47,0.09); }
    .readonly-field { padding:11px 15px; background:var(--cream); border:1.5px solid var(--cream-dark); border-radius:10px; font-size:14px; color:var(--text-soft); font-weight:500; }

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
  <div class="brand">
    
    <span class="brand-name">Employee Management System</span>
  </div>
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
  <!-- SIDEBAR MAROON -->
  <div class="split-sidebar">
    <div class="sidebar-icon">📋</div>
    <div class="sidebar-title">Edit Attendance</div>
    <div class="sidebar-sub">Perbarui data kehadiran karyawan di bawah ini dengan informasi yang tepat.</div>
    <div class="sidebar-divider"></div>
    <div class="info-row">
      <div class="info-row-label">Employees</div>
      <div class="info-row-value"><?= $data['emp_name'] ?></div>
    </div>
    <div class="info-row">
      <div class="info-row-label">Date Attendance</div>
      <div class="info-row-value date"><?= date('l, d F Y', strtotime($data['absence_date'])) ?></div>
    </div>
    <div class="info-row">
      <div class="info-row-label">ID Attendance</div>
      <div class="info-row-value date">#<?= str_pad($data['absence_id'],4,'0',STR_PAD_LEFT) ?></div>
    </div>
  </div>

  <!-- MAIN FORM CREAM/WHITE -->
  <div class="split-main">
    <div class="form-card">
      <div class="form-card-title">Edit Data Kehadiran</div>
      <?php if(isset($error)): ?><div class="error"><?= $error ?></div><?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label>Employees</label>
          <div class="readonly-field"><?= $data['emp_name'] ?></div>
        </div>
        <div class="form-group">
          <label>Date</label>
          <div class="readonly-field"><?= date('d F Y', strtotime($data['absence_date'])) ?></div>
        </div>
        <div class="form-group">
          <label>Status Kehadiran</label>
          <select name="type" class="form-control" required>
            <option value="present" <?= $data['type']=='present'?'selected':'' ?>>Present (Present)</option>
            <option value="sick" <?= $data['type']=='sick'?'selected':'' ?>>Sick (Sick)</option>
            <option value="permission" <?= $data['type']=='permission'?'selected':'' ?>>Permission (Permission)</option>
            <option value="alpha" <?= $data['type']=='alpha'?'selected':'' ?>>Tanpa Keterangan (Alpha)</option>
          </select>
        </div>
        <div class="form-group">
          <label>Status Persetujuan</label>
          <select name="status" class="form-control" required>
            <option value="pending" <?= $data['status']=='pending'?'selected':'' ?>>Pending</option>
            <option value="approved" <?= $data['status']=='approved'?'selected':'' ?>>Approved</option>
            <option value="rejected" <?= $data['status']=='rejected'?'selected':'' ?>>Rejected</option>
          </select>
        </div>
        <div class="form-group">
          <label>Notes / Alasan</label>
          <input type="text" name="reason" class="form-control" value="<?= htmlspecialchars($data['reason']) ?>" placeholder="Tulis keterangan...">
        </div>
        <div class="btn-row">
          <a href="index.php" class="btn btn-cancel">Cancel</a>
          <button type="submit" class="btn btn-submit">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
