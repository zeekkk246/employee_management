<?php
require_once '../koneksi.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $emp_id    = mysqli_real_escape_string($conn, $_POST['emp_id']);
    $task_name = mysqli_real_escape_string($conn, $_POST['task_name']);
    $deadline  = mysqli_real_escape_string($conn, $_POST['deadline_date']);
    
    $sql = "INSERT INTO employee_tasks (emp_id, task_name, deadline_date, status) VALUES ('$emp_id', '$task_name', '$deadline', 'Pending')";
    try {
        if (mysqli_query($conn, $sql)) {
            header('Location: kinerja.php');
            exit;
        } else {
            $error = "Gagal menyimpan tugas: " . mysqli_error($conn);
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
  <title>Add Tugas — EMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --maroon: #7B1D2F; --maroon-dark: #521525; --maroon-mid: #8E233A;
      --cream: #FDF8F3; --cream-mid: #F5ECE2; --cream-border: #E0CFBE; --white: #FFFFFF;
      --shadow-lg: 0 16px 40px rgba(82,21,37,0.12);
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'Plus Jakarta Sans',sans-serif; background:var(--cream); min-height:100vh; display:flex; flex-direction:column; }
    .navbar { background:var(--maroon-dark); padding:0 36px; height:64px; display:flex; align-items:center; justify-content:space-between; }
    .brand-name { font-size:15px; font-weight:800; color:#FFFFFF; }
    
    .form-container { flex:1; display:flex; align-items:center; justify-content:center; padding:40px 20px; }
    .form-card { background:white; width:500px; max-width:100%; border-radius:24px; padding:40px; box-shadow:var(--shadow-lg); border:1px solid var(--cream-border); }
    .form-title { font-size:20px; font-weight:800; color:var(--maroon-dark); margin-bottom:28px; text-align:center; }
    
    .form-group { margin-bottom:20px; }
    .form-group label { display:block; font-size:11px; font-weight:700; color:#5A3525; margin-bottom:8px; text-transform:uppercase; letter-spacing:0.6px; }
    .form-control { width:100%; padding:12px 16px; border:1.5px solid var(--cream-border); border-radius:12px; font-size:14px; font-family:inherit; outline:none; background:var(--cream-mid); transition:all 0.2s; }
    .form-control:focus { border-color:var(--maroon-mid); background:white; box-shadow:0 0 0 4px rgba(123,29,47,0.08); }
    
    .btn-submit { width:100%; padding:14px; border-radius:12px; border:none; background:linear-gradient(135deg, var(--maroon-mid), var(--maroon-dark)); color:white; font-weight:700; font-size:14px; cursor:pointer; margin-top:10px; transition:all 0.2s; }
    .btn-submit:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(123,29,47,0.3); }
    .btn-back { display:block; text-align:center; margin-top:20px; font-size:13px; color:var(--maroon-mid); text-decoration:none; font-weight:600; }
  </style>
</head>
<body>
<div class="navbar"><div class="brand-name">Employee Management System</div></div>
<div class="form-container">
  <div class="form-card">
    <div class="form-title">Berikan Tugas Baru</div>
    <?php if($error): ?><div style="background:#FDF0F0; color:#B85050; padding:12px; border-radius:10px; font-size:13px; font-weight:600; margin-bottom:20px;"><?= $error ?></div><?php endif; ?>
    <form method="POST">
      <div class="form-group">
        <label>Pilih Employees</label>
        <select name="emp_id" class="form-control" required>
          <option value="">-- Pilih Karyawan --</option>
          <?php while($e = mysqli_fetch_assoc($employees)): ?>
            <option value="<?= $e['emp_id'] ?>"><?= $e['emp_name'] ?> (<?= $e['emp_id'] ?>)</option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Name / Deskripsi Tugas</label>
        <input type="text" name="task_name" class="form-control" placeholder="Misal: Selesaikan laporan akhir bulan" required>
      </div>
      <div class="form-group">
        <label>Batas Waktu (Deadline)</label>
        <input type="date" name="deadline_date" class="form-control" required>
      </div>
      <button type="submit" class="btn-submit">Berikan Tugas sekarang</button>
      <a href="kinerja.php" class="btn-back">Back ke Reports</a>
    </form>
  </div>
</div>
</body>
</html>
