<?php
require_once 'koneksi.php';
require_once 'functions.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    
    $res = mysqli_query($conn, "SELECT * FROM admins WHERE username='$username'");
    if (mysqli_num_rows($res) > 0) {
        $admin = mysqli_fetch_assoc($res);
        if (password_verify($_POST['password'], $admin['password'])) {
            $_SESSION['admin_id']   = $admin['admin_id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_role'] = $admin['role'];
            $_SESSION['last_activity'] = time();
            
            // Format role display name
            $role_display = [
                'admin' => 'Super Administrator',
                'hr_specialist' => 'HR Specialist',
                'hr_admin' => 'HR Admin'
            ];
            $display_name = $role_display[$admin['role']] ?? 'User';
            
            $_SESSION['login_notif_msg'] = "Login sebagai : " . $admin['full_name'] . " (" . $display_name . ")";
            
            // Log the login
            log_login($conn, $admin['admin_id']);
            log_activity($conn, $admin['admin_id'], 'LOGIN', 'Admin login ke dalam sistem.');
            
            header("Location: index.php");
            exit;
        } else {
            $error = "Username atau password salah!";
        }
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin — EMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --maroon: #7B1D2F; --maroon-dark: #521525; --maroon-mid: #8E233A;
      --maroon-light: #B85572;
      --cream: #FDF8F3; --cream-mid: #F5ECE2; --cream-dark: #EEDED0;
      --cream-border: #E0CFBE; --white: #FFFFFF;
      --text-dark: #2B1510; --text-mid: #5A3525; --text-soft: #9A7060;
      --shadow-lg: 0 24px 60px rgba(82,21,37,0.30);
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body { 
      font-family:'Plus Jakarta Sans',sans-serif; color:var(--text-dark); 
      height:100vh; display:flex; align-items:center; justify-content:center;
      background: linear-gradient(135deg, var(--maroon-dark) 0%, var(--maroon) 50%, var(--cream) 100%);
      position:relative; overflow:hidden;
    }
    
    body::before {
      content:''; position:absolute; border-radius:50%; width:800px; height:800px; top:-200px; left:-200px;
      background:rgba(255,255,255,0.03); z-index:0; pointer-events:none;
    }
    body::after {
      content:''; position:absolute; border-radius:50%; width:600px; height:600px; bottom:-100px; right:-100px;
      background:rgba(255,255,255,0.04); z-index:0; pointer-events:none;
    }

    .login-wrapper {
      display:flex; width:900px; max-width:95%; height:550px; background:var(--white);
      border-radius:24px; box-shadow:var(--shadow-lg); overflow:hidden; position:relative; z-index:1;
    }
    
    .login-hero {
      width:45%; background:linear-gradient(155deg, var(--maroon-dark) 0%, var(--maroon) 55%, var(--maroon-light) 100%);
      padding:60px 50px; display:flex; flex-direction:column; justify-content:space-between; position:relative; overflow:hidden;
    }
    .login-hero::before {
      content:''; position:absolute; width:100%; height:100%; top:0; left:0;
      background:url('data:image/svg+xml;utf8,<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><circle cx="10" cy="10" r="1.5" fill="rgba(255,255,255,0.1)"/></svg>') repeat; 
      background-size:20px 20px; z-index:0;
    }
    .hero-content { position:relative; z-index:1; }
    
    .brand-mark {
      width:48px; height:48px; border-radius:14px; background:rgba(255,255,255,0.15); border:1px solid rgba(255,255,255,0.25);
      display:flex; align-items:center; justify-content:center; font-size:20px; font-weight:800; color:white; margin-bottom:30px;
    }
    .hero-title { font-size:32px; font-weight:800; color:white; line-height:1.2; letter-spacing:-1px; margin-bottom:14px; }
    .hero-sub { font-size:14px; color:rgba(255,255,255,0.7); line-height:1.7; }
    
    .login-form-area {
      width:55%; padding:60px 70px; background:var(--cream); display:flex; flex-direction:column; justify-content:center;
    }
    .form-title { font-size:24px; font-weight:800; color:var(--text-dark); margin-bottom:8px; letter-spacing:-0.5px; }
    .form-sub { font-size:14px; color:var(--text-soft); font-weight:500; margin-bottom:36px; }
    
    .form-group { margin-bottom:20px; }
    .form-group label { display:block; font-size:12px; font-weight:700; color:var(--text-mid); margin-bottom:8px; text-transform:uppercase; letter-spacing:0.8px; }
    .form-control {
      width:100%; padding:14px 18px; border-radius:12px; border:1px solid var(--cream-border); background:var(--white);
      font-size:14px; font-family:'Plus Jakarta Sans',sans-serif; color:var(--text-dark); transition:all 0.2s;
    }
    .form-control:focus { outline:none; border-color:var(--maroon-light); box-shadow:0 0 0 4px rgba(184,85,114,0.1); }
    
    .btn-login {
      width:100%; padding:14px; border-radius:12px; background:linear-gradient(135deg, var(--maroon-mid), var(--maroon-dark));
      color:white; font-size:15px; font-weight:700; border:none; cursor:pointer; transition:all 0.2s; box-shadow:0 4px 14px rgba(123,29,47,0.3); margin-top:12px;
    }
    .btn-login:hover { transform:translateY(-2px); box-shadow:0 6px 20px rgba(123,29,47,0.4); }
    
    .alert-err { background:#FDF0F0; color:#B85050; padding:14px 18px; border-radius:10px; margin-bottom:24px; font-size:13.5px; font-weight:600; border:1px solid #F0CECE; display:flex; align-items:center; gap:10px; }
    .alert-err svg { width:18px; height:18px; }
    


    
  </style>
</head>
<body>

  <div class="login-wrapper">
    <div class="login-hero">
      <div class="hero-content">
        
        <div class="hero-title">Employee<br>Management<br>System.</div>
        <div class="hero-sub">Platform sentralisasi data SDM untuk mempermudah monitoring, absensi, dan laporan penggajian perusahaan.</div>
      </div>
      <div style="position:relative; z-index:1; font-size:12px; color:rgba(255,255,255,0.4); font-weight:500;">
        &copy; 2026 EMS Secure Admin
      </div>
    </div>
    
    <div class="login-form-area">
      <div class="form-title">Login Administrator</div>
      <div class="form-sub">Silakan masuk menggunakan kredensial Anda.</div>
      
      <?php if($error): ?>
      <div class="alert-err">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        <span><?= $error ?></span>
      </div>
      <?php endif; ?>
      
      <?php if(isset($_GET['msg'])): ?>
      <div class="alert-err" style="background:#FFF9F0; border-color:#FFD9A0; color:#854D0E;">
        <span><?= htmlspecialchars($_GET['msg']) ?></span>
      </div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" class="form-control" placeholder="Masukkan admin username" required autofocus>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        
        <button type="submit" class="btn-login">Masuk ke Dashboard</button>
      </form>
    </div>
  </div>


  <?php include 'deadpool.php'; ?>
</body>

</html>
