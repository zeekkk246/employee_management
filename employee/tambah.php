<?php
require_once '../koneksi.php';

// Generate new emp_id
$res_id = mysqli_query($conn, "SELECT emp_id FROM employee ORDER BY emp_id DESC LIMIT 1");
$row_id = mysqli_fetch_assoc($res_id);
if ($row_id) {
    // extract numbers and add 1
    $last_num = intval(substr($row_id['emp_id'], 1));
    $new_id = 'E' . str_pad($last_num + 1, 3, '0', STR_PAD_LEFT);
} else {
    $new_id = 'E001';
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama=$_POST['emp_name']; $email=$_POST['email']; $phone=$_POST['phone'];
    $gender=$_POST['gender']; $birth_date=$_POST['birth_date']; $address=$_POST['address'];
    $hire=$_POST['hire_date']; $dept_id=$_POST['dept_id']; $pos_id=$_POST['position_id']; $status=$_POST['status'];
    
    // Photo Upload Logic
    $photo_name = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo_name = $new_id . "_" . time() . "." . $ext;
        $target = "../uploads/employees/" . $photo_name;
        move_uploaded_file($_FILES['photo']['tmp_name'], $target);
    }

    $sql = "INSERT INTO employee (emp_id, emp_name, gender, birth_date, email, phone, address, hire_date, dept_id, position_id, photo, status) VALUES ('$new_id', '$nama', '$gender', '$birth_date', '$email', '$phone', '$address', '$hire', '$dept_id', '$pos_id', '$photo_name', '$status')";
    try {
        if (mysqli_query($conn, $sql)) { header('Location: index.php'); exit; }
        else { $error = "Gagal menyimpan data: " . mysqli_error($conn); }
    } catch (Exception $e) {
        $error = "Terjadi kesalahan: " . $e->getMessage();
    }
}
$departments = mysqli_query($conn, "SELECT * FROM department");
$pos_res     = mysqli_query($conn, "SELECT * FROM positions");
$all_positions = [];
while($p = mysqli_fetch_assoc($pos_res)) {
    $all_positions[] = $p;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Karyawan — EMS</title>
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
    .split-sidebar { width:36%; flex-shrink:0; background:linear-gradient(155deg, var(--maroon-dark) 0%, var(--maroon) 55%, var(--maroon-light) 100%); padding:52px 44px; position:relative; overflow:hidden; display:flex; flex-direction:column; justify-content:center; }
    .split-sidebar::before { content:''; position:absolute; border-radius:50%; width:380px; height:380px; bottom:-100px; right:-80px; background:rgba(255,255,255,0.06); }
    .split-sidebar::after  { content:''; position:absolute; border-radius:50%; width:160px; height:160px; top:40px; left:-50px; background:rgba(255,255,255,0.04); }
    .sidebar-icon { width:64px; height:64px; border-radius:18px; background:rgba(255,255,255,0.15); border:1px solid rgba(255,255,255,0.25); display:flex; align-items:center; justify-content:center; font-size:28px; margin-bottom:28px; position:relative; z-index:1; }
    .sidebar-title { font-size:22px; font-weight:800; color:white; letter-spacing:-0.5px; margin-bottom:10px; position:relative; z-index:1; }
    .sidebar-sub { font-size:13px; color:rgba(255,255,255,0.65); line-height:1.7; position:relative; z-index:1; }
    .sidebar-divider { height:1px; background:rgba(255,255,255,0.15); margin:28px 0; position:relative; z-index:1; }
    .tip-item { display:flex; align-items:flex-start; gap:10px; margin-bottom:14px; position:relative; z-index:1; }
    .tip-dot { width:6px; height:6px; border-radius:50%; background:rgba(255,255,255,0.5); flex-shrink:0; margin-top:5px; }
    .tip-text { font-size:12px; color:rgba(255,255,255,0.65); line-height:1.6; }
    .split-main { flex:1; background:var(--cream); padding:48px 44px; display:flex; align-items:flex-start; }
    .form-card { background:var(--white); border:1px solid var(--cream-border); border-radius:20px; padding:36px; width:100%; box-shadow:var(--shadow-lg); }
    .form-card-title { font-size:17px; font-weight:800; color:var(--text-dark); margin-bottom:24px; padding-bottom:18px; border-bottom:1px solid var(--cream-dark); letter-spacing:-0.3px; }
    .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:0 20px; }
    .form-group { margin-bottom:20px; }
    .form-group.full { grid-column:1/-1; }
    .form-group label { display:block; font-size:11px; font-weight:700; color:var(--text-mid); margin-bottom:7px; text-transform:uppercase; letter-spacing:0.6px; }
    .form-control { width:100%; padding:10px 14px; border:1.5px solid var(--cream-border); border-radius:10px; font-size:14px; font-family:'Plus Jakarta Sans',sans-serif; color:var(--text-dark); background:var(--cream-mid); outline:none; transition:all 0.2s; }
    .form-control:focus { border-color:var(--maroon-mid); background:var(--white); box-shadow:0 0 0 3px rgba(123,29,47,0.09); }
    .btn-row { display:flex; justify-content:flex-end; gap:12px; margin-top:28px; padding-top:20px; border-top:1px solid var(--cream-dark); }
    .btn { padding:10px 22px; border-radius:10px; font-size:13px; font-weight:700; border:none; cursor:pointer; text-decoration:none; display:inline-flex; align-items:center; gap:6px; transition:all 0.18s; font-family:'Plus Jakarta Sans',sans-serif; }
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
</div>
<div class="split-layout">
  <div class="split-sidebar">
    <div class="sidebar-icon">👤</div>
    <div class="sidebar-title">Add Employees</div>
    <div class="sidebar-sub">Daftarkan karyawan baru ke dalam sistem manajemen SDM perusahaan.</div>
    <div class="sidebar-divider"></div>
    <div class="tip-item"><div class="tip-dot"></div><div class="tip-text">Isi semua field yang wajib diisi (bertanda required)</div></div>
    <div class="tip-item"><div class="tip-dot"></div><div class="tip-text">Pilih departemen dan jabatan yang sesuai</div></div>
    <div class="tip-item"><div class="tip-dot"></div><div class="tip-text">Status default karyawan baru adalah "Active"</div></div>
  </div>
  <div class="split-main">
    <div class="form-card">
      <div class="form-card-title">Employee Data Baru</div>
      <?php if(!empty($error)): ?>
        <div style="background:#FDF0F0; color:#B85050; padding:12px; border-radius:10px; margin-bottom:20px; font-size:13px; font-weight:600; border:1px solid #F0CECE;">
            <?= $error ?>
        </div>
      <?php endif; ?>
      <form method="POST" enctype="multipart/form-data">
        <div class="form-grid">
          <div class="form-group">
            <label>ID Employees</label>
            <input type="text" value="<?= $new_id ?>" class="form-control" style="background:#F4F4F4; font-weight:bold; color:var(--maroon);" readonly>
          </div>
          <div class="form-group">
            <label>Foto Profil</label>
            <input type="file" name="photo" class="form-control" accept="image/*">
          </div>
          <div class="form-group full">
            <label>Full Name</label>
            <input type="text" name="emp_name" class="form-control" placeholder="Nama lengkap karyawan" required>
          </div>
          <div class="form-group">
            <label>Gender</label>
            <select name="gender" class="form-control" required>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
            </select>
          </div>
          <div class="form-group">
            <label>Birth Date</label>
            <input type="date" name="birth_date" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Email Perusahaan</label>
            <input type="email" name="email" class="form-control" placeholder="email@perusahaan.com" required>
          </div>
          <div class="form-group">
            <label>Nomor Telepon</label>
            <input type="text" name="phone" class="form-control" placeholder="08xxxxxxxxxx">
          </div>
          <div class="form-group full">
            <label>Address Lengkap</label>
            <textarea name="address" class="form-control" rows="2" placeholder="Masukkan alamat tinggal saat ini..."></textarea>
          </div>
          <div class="form-group">
            <label>Hire Date (Hire Date)</label>
            <input type="date" name="hire_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
          </div>
          <div class="form-group">
            <label>Status Employees</label>
            <select name="status" class="form-control">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
              <option value="resigned">Resigned</option>
            </select>
          </div>
          <div class="form-group">
            <label>Departments</label>
            <select name="dept_id" id="dept_id" class="form-control" required onchange="filterPositions()">
              <option value="">-- Pilih Departemen --</option>
              <?php mysqli_data_seek($departments, 0); while ($d = mysqli_fetch_assoc($departments)): ?>
              <option value="<?= $d['dept_id'] ?>"><?= $d['dept_name'] ?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Position</label>
            <select name="position_id" id="position_id" class="form-control" required>
              <option value="">-- Pilih Departemen Dahulu --</option>
            </select>
          </div>
        </div>
        
        <script>
          const allPositions = <?= json_encode($all_positions) ?>;
          
          function formatRupiah(num) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(num).replace('IDR', 'Rp');
          }

          function filterPositions() {
            const deptId = document.getElementById('dept_id').value;
            const posSelect = document.getElementById('position_id');
            
            // Clear current options
            posSelect.innerHTML = '<option value="">-- Pilih Jabatan --</option>';
            
            if (!deptId) {
              posSelect.innerHTML = '<option value="">-- Pilih Departemen Dahulu --</option>';
              return;
            }
            
            // Filter and append
            const filtered = allPositions.filter(p => p.dept_id == deptId);
            
            if (filtered.length === 0) {
              posSelect.innerHTML = '<option value="">-- Tidak ada jabatan di dept ini --</option>';
            } else {
              filtered.forEach(p => {
                const opt = document.createElement('option');
                opt.value = p.position_id;
                opt.textContent = p.position_name + ' — (' + formatRupiah(p.base_salary) + ')';
                posSelect.appendChild(opt);
              });
            }
          }
        </script>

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