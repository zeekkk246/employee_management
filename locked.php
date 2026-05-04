<?php require_once 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Akses Terkunci — EMS</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
  <style>
    :root { --maroon: #7B1D2F; --cream: #FDF8F3; }
    body { font-family:'Plus Jakarta Sans', sans-serif; background:var(--cream); display:flex; align-items:center; justify-content:center; height:100vh; margin:0; }
    .card { background:white; padding:50px; border-radius:30px; box-shadow:0 20px 50px rgba(123,29,47,0.1); text-align:center; max-width:400px; }
    .icon { font-size:60px; margin-bottom:20px; }
    h1 { color:var(--maroon); margin:0; font-size:24px; font-weight:800; }
    p { color:#666; margin:15px 0 30px; line-height:1.6; }
    .btn { background:var(--maroon); color:white; padding:12px 30px; border-radius:12px; text-decoration:none; font-weight:700; display:inline-block; transition:0.3s; }
    .btn:hover { transform:translateY(-2px); box-shadow:0 10px 20px rgba(123,29,47,0.2); }
  </style>
</head>
<body>
  <div class="card">
    <div class="icon">🔒</div>
    <h1>Akses Terbatas</h1>
    <p>Maaf, Anda tidak memiliki izin untuk mengakses modul ini. Silakan hubungi Super Admin jika ini adalah kesalahan.</p>
    <a href="index.php" class="btn">Back ke Dashboard</a>
  </div>
</body>
</html>
