<?php
require_once '../koneksi.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date      = mysqli_real_escape_string($conn, $_POST['expense_date']);
    $item      = mysqli_real_escape_string($conn, $_POST['item_name']);
    $amount    = mysqli_real_escape_string($conn, $_POST['amount']);
    $category  = mysqli_real_escape_string($conn, $_POST['category']);
    $note      = mysqli_real_escape_string($conn, $_POST['note']);
    
    $admin_id = intval($_SESSION['admin_id'] ?? 0);
    $sql = "INSERT INTO office_expenses (expense_date, item_name, amount, category, note, admin_id) VALUES ('$date', '$item', '$amount', '$category', '$note', " . ($admin_id > 0 ? $admin_id : 'NULL') . ")";
    if (mysqli_query($conn, $sql)) {
        header('Location: pengeluaran.php');
        exit;
    } else {
        $error = "Terjadi kesalahan: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Catat Pengeluaran — EMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --maroon: #7B1D2F; --maroon-dark: #521525; --maroon-mid: #8E233A;
      --cream: #FDF8F3; --cream-mid: #F5ECE2; --cream-border: #E0CFBE;
      --white: #FFFFFF; --shadow-lg: 0 16px 40px rgba(82,21,37,0.12);
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'Plus Jakarta Sans',sans-serif; background:var(--cream); min-height:100vh; display:flex; flex-direction:column; }
    .navbar { background:var(--maroon-dark); height:64px; display:flex; align-items:center; padding:0 36px; color:white; }
    .form-container { flex:1; display:flex; align-items:center; justify-content:center; padding:40px 20px; }
    .form-card { background:white; width:520px; border-radius:24px; padding:40px; box-shadow:var(--shadow-lg); border:1px solid var(--cream-border); }
    .form-title { font-size:20px; font-weight:800; color:var(--maroon-dark); margin-bottom:24px; text-align:center; }
    .form-group { margin-bottom:20px; }
    .form-group label { display:block; font-size:11px; font-weight:700; color:#5A3525; margin-bottom:8px; text-transform:uppercase; }
    .form-control { width:100%; padding:12px 16px; border:1.5px solid var(--cream-border); border-radius:12px; font-size:14px; background:var(--cream-mid); outline:none; font-family:inherit; }
    .form-control:focus { border-color:var(--maroon-mid); background:white; }
    .btn-submit { width:100%; padding:14px; border-radius:12px; border:none; background:linear-gradient(135deg, var(--maroon-mid), var(--maroon-dark)); color:white; font-weight:700; cursor:pointer; }
    .btn-back { display:block; text-align:center; margin-top:20px; font-size:13px; color:var(--maroon-mid); text-decoration:none; font-weight:600; }
  </style>
</head>
<body>
<div class="navbar"><div style="font-weight:800;">Office Expense Management</div></div>
<div class="form-container">
  <div class="form-card">
    <div class="form-title">Catat Biaya Operasional</div>
    <form method="POST">
      <div class="form-group">
        <label>Date Expenses</label>
        <input type="date" name="expense_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
      </div>
      <div class="form-group">
        <label>Kategori</label>
        <select name="category" class="form-control" required>
          <option value="Operational">Operational (Listrik/Air/Wifi)</option>
          <option value="Maintenance">Maintenance (Perbaikan)</option>
          <option value="Food">Food (Konsumsi Kantor)</option>
          <option value="Equipment">Equipment (Aset/Alat)</option>
          <option value="Others">Lain-lain</option>
        </select>
      </div>
      <div class="form-group">
        <label>Name Pengeluaran / Item</label>
        <input type="text" name="item_name" class="form-control" placeholder="Misal: Tagihan Wifi Ruang Depan" required>
      </div>
      <div class="form-group">
        <label>Amount Biaya (Rp)</label>
        <input type="number" name="amount" class="form-control" placeholder="100000" required>
      </div>
      <div class="form-group">
        <label>Catatan Tambahan</label>
        <textarea name="note" class="form-control" rows="2" placeholder="Detail pengeluaran..."></textarea>
      </div>
      <button type="submit" class="btn-submit">Save Expenses</button>
      <a href="pengeluaran.php" class="btn-back">Back ke Reports</a>
    </form>
  </div>
</div>
</body>
</html>
