<?php
require_once '../koneksi.php';

$role = $_SESSION['admin_role'];
if (!is_allowed($role, 'projects/index.php')) {
    header('Location: ../locked.php');
    exit;
}

$pid = intval($_GET['id'] ?? 0);
if (!$pid) {
    header('Location: index.php');
    exit;
}

$success = '';
$error   = '';

// ---------- HANDLE SAVE ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_project'])) {
    $name        = mysqli_real_escape_string($conn, $_POST['project_name']);
    $desc        = mysqli_real_escape_string($conn, $_POST['description']);
    $deadline    = mysqli_real_escape_string($conn, $_POST['deadline']);
    $status      = mysqli_real_escape_string($conn, $_POST['status']);
    $assigned    = $_POST['emp_ids'] ?? [];

    $upd = "UPDATE projects SET project_name='$name', description='$desc', deadline='$deadline', status='$status' WHERE project_id=$pid";
    if (mysqli_query($conn, $upd)) {
        // Rebuild assignments
        mysqli_query($conn, "DELETE FROM project_assignments WHERE project_id=$pid");
        foreach ($assigned as $eid) {
            $eid      = mysqli_real_escape_string($conn, $eid);
            $rp       = mysqli_real_escape_string($conn, $_POST['role_'.$eid] ?? 'Member');
            mysqli_query($conn, "INSERT INTO project_assignments (project_id, emp_id, role_in_project) VALUES ($pid, '$eid', '$rp')");
        }
        log_activity($conn, $_SESSION['admin_id'], 'EDIT_PROJECT', "Edit project ID: $pid — $name");
        $success = 'Changes successfully saved!';
    } else {
        $error = 'Gagal menyimpan: ' . mysqli_error($conn);
    }
}

// ---------- FETCH DATA ----------
$proj = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM projects WHERE project_id=$pid"));
if (!$proj) {
    header('Location: index.php');
    exit;
}

$team_res    = mysqli_query($conn, "SELECT pa.*, e.emp_name FROM project_assignments pa JOIN employee e ON pa.emp_id = e.emp_id WHERE pa.project_id=$pid");
$team_ids    = [];
$team_roles  = [];
while ($t = mysqli_fetch_assoc($team_res)) {
    $team_ids[]               = $t['emp_id'];
    $team_roles[$t['emp_id']] = $t['role_in_project'];
}

$all_emp = mysqli_query($conn, "SELECT emp_id, emp_name FROM employee WHERE status='active' ORDER BY emp_name ASC");

$back = isset($_GET['from']) && $_GET['from'] === 'laporan'
      ? '../laporan/projects.php'
      : 'index.php';

$days_left = !empty($proj['deadline']) ? round((strtotime($proj['deadline']) - time()) / 86400) : 0;
$status_colors = [
    'Planning'  => ['bg'=>'#F3F4F6','color'=>'#374151'],
    'Ongoing'   => ['bg'=>'#DBEAFE','color'=>'#1E40AF'],
    'Finished'  => ['bg'=>'#D1FAE5','color'=>'#065F46'],
    'Overdue'   => ['bg'=>'#FEE2E2','color'=>'#B91C1C'],
];
$sc = $status_colors[$proj['status']] ?? $status_colors['Planning'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Project — EMS</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --maroon:#7B1D2F; --maroon-dark:#521525; --maroon-mid:#8E233A; --maroon-light:#B85572;
      --cream:#FDF8F3; --cream-mid:#F5ECE2; --cream-dark:#EEDED0; --cream-border:#E0CFBE;
      --white:#FFFFFF; --text-dark:#2B1510; --text-mid:#5A3525; --text-soft:#9A7060;
      --shadow-sm:0 2px 8px rgba(82,21,37,.10); --shadow-md:0 6px 24px rgba(82,21,37,.14);
      --shadow-lg:0 16px 48px rgba(82,21,37,.18);
    }
    *{margin:0;padding:0;box-sizing:border-box;}
    body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--cream);color:var(--text-dark);min-height:100vh;}

    /* NAV */
    .navbar{background:var(--maroon-dark);padding:0 36px;height:64px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:99;box-shadow:0 2px 20px rgba(82,21,37,.4);}
    .brand-name{font-size:15px;font-weight:800;color:#fff;letter-spacing:-.2px;}
    .nav-back{display:flex;align-items:center;gap:8px;color:rgba(255,255,255,.75);text-decoration:none;font-size:13px;font-weight:600;transition:.2s;}
    .nav-back:hover{color:#fff;}
    .nav-back svg{width:16px;height:16px;}

    /* HERO */
    .hero{background:linear-gradient(135deg,var(--maroon-dark) 0%,var(--maroon) 55%,var(--maroon-light) 100%);padding:48px 0 88px;position:relative;overflow:hidden;}
    .hero::before{content:'';position:absolute;width:520px;height:520px;border-radius:50%;border:1px solid rgba(255,255,255,.06);top:-180px;right:-120px;}
    .hero::after{content:'';position:absolute;width:300px;height:300px;border-radius:50%;border:1px solid rgba(255,255,255,.05);bottom:-100px;left:80px;}
    .hero-inner{max-width:1100px;margin:0 auto;padding:0 32px;position:relative;z-index:1;}
    .hero-eyebrow{font-size:11px;font-weight:700;color:rgba(255,255,255,.6);text-transform:uppercase;letter-spacing:1.2px;margin-bottom:10px;}
    .hero-title{font-size:30px;font-weight:800;color:#fff;letter-spacing:-.6px;line-height:1.25;}
    .hero-meta{display:flex;gap:20px;margin-top:16px;flex-wrap:wrap;}
    .hero-chip{display:flex;align-items:center;gap:6px;font-size:12px;font-weight:600;color:rgba(255,255,255,.75);}
    .hero-chip span{display:inline-block;width:7px;height:7px;border-radius:50%;background:rgba(255,255,255,.5);}
    .status-hero-pill{display:inline-block;padding:4px 14px;border-radius:100px;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.7px;}

    /* LAYOUT */
    .page-body{max-width:1100px;margin:-52px auto 0;padding:0 32px 60px;position:relative;z-index:10;}

    /* ALERT */
    .alert{padding:14px 18px;border-radius:12px;font-size:13px;font-weight:600;margin-bottom:24px;display:flex;align-items:center;gap:10px;}
    .alert-success{background:#D1FAE5;color:#065F46;border:1px solid #A7F3D0;}
    .alert-error{background:#FEE2E2;color:#B91C1C;border:1px solid #FECACA;}

    /* CARDS */
    .two-col{display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start;}
    .card{background:var(--white);border:1px solid var(--cream-border);border-radius:20px;box-shadow:var(--shadow-md);overflow:hidden;}
    .card-head{padding:22px 28px;border-bottom:1px solid var(--cream-dark);display:flex;align-items:center;gap:10px;}
    .card-icon{width:36px;height:36px;border-radius:10px;background:rgba(123,29,47,.08);display:flex;align-items:center;justify-content:center;font-size:16px;}
    .card-title{font-size:15px;font-weight:800;color:var(--maroon-dark);}
    .card-body{padding:28px;}

    /* FORM */
    .form-group{margin-bottom:20px;}
    .form-group label{display:block;font-size:11px;font-weight:700;color:var(--text-soft);margin-bottom:8px;text-transform:uppercase;letter-spacing:.6px;}
    .form-control{width:100%;padding:11px 15px;border:1.5px solid var(--cream-border);border-radius:10px;font-size:13.5px;font-family:'Plus Jakarta Sans',sans-serif;color:var(--text-dark);background:var(--cream-mid);outline:none;transition:.2s;}
    .form-control:focus{border-color:var(--maroon-mid);background:#fff;box-shadow:0 0 0 3px rgba(123,29,47,.08);}
    textarea.form-control{resize:vertical;min-height:90px;}
    .two-field{display:grid;grid-template-columns:1fr 1fr;gap:16px;}

    /* TEAM EDITOR */
    .emp-list{max-height:320px;overflow-y:auto;border:1.5px solid var(--cream-border);border-radius:12px;background:var(--cream-mid);}
    .emp-item{display:flex;align-items:center;gap:12px;padding:10px 14px;border-bottom:1px solid var(--cream-dark);transition:.15s;}
    .emp-item:last-child{border-bottom:none;}
    .emp-item:hover{background:rgba(123,29,47,.04);}
    .emp-item input[type=checkbox]{width:16px;height:16px;accent-color:var(--maroon);cursor:pointer;flex-shrink:0;}
    .emp-label{flex:1;font-size:13px;font-weight:600;color:var(--text-dark);cursor:pointer;}
    .emp-id-tag{font-size:10px;font-weight:700;color:var(--text-soft);background:var(--cream-dark);padding:2px 6px;border-radius:5px;}
    .role-input{width:130px;padding:5px 10px;font-size:12px;border:1.5px solid var(--cream-border);border-radius:8px;background:#fff;outline:none;font-family:inherit;color:var(--text-dark);}
    .role-input:focus{border-color:var(--maroon-mid);}

    /* SIDEBAR INFO */
    .info-row{display:flex;justify-content:space-between;align-items:flex-start;padding:14px 0;border-bottom:1px solid var(--cream-dark);}
    .info-row:last-child{border-bottom:none;}
    .info-label{font-size:11px;font-weight:700;color:var(--text-soft);text-transform:uppercase;letter-spacing:.5px;}
    .info-val{font-size:13px;font-weight:700;color:var(--text-dark);text-align:right;max-width:180px;}

    /* TEAM PILLS (sidebar) */
    .team-pill{display:flex;align-items:center;gap:8px;padding:8px 12px;background:var(--cream-mid);border:1px solid var(--cream-dark);border-radius:10px;margin-bottom:8px;}
    .t-avatar{width:28px;height:28px;border-radius:8px;background:var(--maroon);color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;flex-shrink:0;}
    .t-info{min-width:0;}
    .t-name{font-size:12px;font-weight:700;color:var(--text-dark);}
    .t-role{font-size:10px;font-weight:600;color:var(--text-soft);}

    /* BUTTONS */
    .btn-row{display:flex;justify-content:flex-end;gap:12px;margin-top:28px;padding-top:22px;border-top:1px solid var(--cream-dark);}
    .btn{padding:11px 26px;border-radius:10px;font-size:13px;font-weight:700;border:none;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:.18s;font-family:inherit;}
    .btn-primary{background:linear-gradient(135deg,var(--maroon-mid),var(--maroon-dark));color:#fff;box-shadow:0 3px 12px rgba(123,29,47,.32);}
    .btn-primary:hover{box-shadow:0 5px 18px rgba(123,29,47,.42);transform:translateY(-1px);}
    .btn-secondary{background:var(--cream-mid);color:var(--text-mid);border:1px solid var(--cream-border);}
    .btn-secondary:hover{background:var(--cream-dark);}

    /* DAYS BADGE */
    .days-badge{display:inline-block;padding:5px 14px;border-radius:20px;font-size:11px;font-weight:800;}
    .days-ok{background:#D1FAE5;color:#065F46;}
    .days-warn{background:#FEF3C7;color:#92400E;}
    .days-late{background:#FEE2E2;color:#B91C1C;}
    .days-today{background:#DBEAFE;color:#1E40AF;}

    @media(max-width:900px){.two-col{grid-template-columns:1fr;}}
  </style>
</head>
<body>
<div class="navbar">
  <span class="brand-name">Employee Management System</span>
  <a href="<?= $back ?>" class="nav-back">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
    Kembali
  </a>
</div>

<div class="hero">
  <div class="hero-inner">
    <div class="hero-eyebrow">📁 Project ID #<?= $proj['project_id'] ?></div>
    <div class="hero-title"><?= htmlspecialchars($proj['project_name']) ?></div>
    <div class="hero-meta">
      <div class="hero-chip">
        <span></span>
        <span class="status-hero-pill" style="background:<?= $sc['bg'] ?>;color:<?= $sc['color'] ?>;"><?= $proj['status'] ?></span>
      </div>
      <div class="hero-chip">
        <span></span>
        Deadline: <?= !empty($proj['deadline']) ? date('d M Y', strtotime($proj['deadline'])) : 'Not set' ?>
      </div>
      <div class="hero-chip">
        <span></span>
        <?= count($team_ids) ?> Anggota Tim
      </div>
      <div class="hero-chip">
        <span></span>
        Dibuat: <?= !empty($proj['created_at']) ? date('d M Y', strtotime($proj['created_at'])) : '-' ?>
      </div>
    </div>
  </div>
</div>

<div class="page-body">

  <?php if ($success): ?>
    <div class="alert alert-success">✅ <?= $success ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-error">❌ <?= $error ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="two-col">

      <!-- LEFT: EDIT FORM -->
      <div>
        <div class="card" style="margin-bottom:24px;">
          <div class="card-head">
            <div class="card-icon">✏️</div>
            <div class="card-title">Edit Informasi Project</div>
          </div>
          <div class="card-body">

            <div class="form-group">
              <label>Name Proyek</label>
              <input type="text" name="project_name" class="form-control"
                     value="<?= htmlspecialchars($proj['project_name']) ?>" required>
            </div>

            <div class="form-group">
              <label>Description Proyek</label>
              <textarea name="description" class="form-control"><?= htmlspecialchars($proj['description']) ?></textarea>
            </div>

            <div class="two-field">
              <div class="form-group">
                <label>Deadline</label>
                <input type="date" name="deadline" class="form-control"
                       value="<?= $proj['deadline'] ?>" required>
              </div>
              <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                  <?php foreach(['Planning','Ongoing','Finished','Overdue'] as $s): ?>
                    <option value="<?= $s ?>" <?= $proj['status']===$s?'selected':'' ?>><?= $s ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="btn-row">
              <a href="<?= $back ?>" class="btn btn-secondary">Cancel</a>
              <button type="submit" name="save_project" class="btn btn-primary">
                💾 Simpan Perubahan
              </button>
            </div>

          </div>
        </div>

        <!-- TEAM EDITOR -->
        <div class="card">
          <div class="card-head">
            <div class="card-icon">👥</div>
            <div class="card-title">Kelola Team Members</div>
          </div>
          <div class="card-body">
            <p style="font-size:12px;color:var(--text-soft);margin-bottom:14px;">
              Centang karyawan yang tergabung dan isi peran mereka di proyek ini.
            </p>
            <div class="emp-list">
              <?php mysqli_data_seek($all_emp, 0); while($e = mysqli_fetch_assoc($all_emp)):
                $checked  = in_array($e['emp_id'], $team_ids);
                $roleVal  = $team_roles[$e['emp_id']] ?? '';
              ?>
              <div class="emp-item">
                <input type="checkbox" name="emp_ids[]" value="<?= $e['emp_id'] ?>"
                       id="emp_<?= $e['emp_id'] ?>" <?= $checked?'checked':'' ?>>
                <label class="emp-label" for="emp_<?= $e['emp_id'] ?>">
                  <?= htmlspecialchars($e['emp_name']) ?>
                  <span class="emp-id-tag"><?= $e['emp_id'] ?></span>
                </label>
                <input type="text" name="role_<?= $e['emp_id'] ?>" class="role-input"
                       placeholder="Peran…" value="<?= htmlspecialchars($roleVal) ?>">
              </div>
              <?php endwhile; ?>
            </div>
            <p style="font-size:11px;color:var(--text-soft);margin-top:10px;">
              * Klik "Save Changes" di atas untuk menyimpan perubahan tim sekaligus.
            </p>
          </div>
        </div>
      </div>

      <!-- RIGHT: INFO SIDEBAR -->
      <div>
        <div class="card" style="margin-bottom:24px;">
          <div class="card-head">
            <div class="card-icon">📊</div>
            <div class="card-title">Ringkasan Project</div>
          </div>
          <div class="card-body">
            <div class="info-row">
              <span class="info-label">Project ID</span>
              <span class="info-val" style="color:var(--maroon);font-weight:800;">#<?= $proj['project_id'] ?></span>
            </div>
            <div class="info-row">
              <span class="info-label">Status</span>
              <span class="info-val">
                <span style="padding:4px 12px;border-radius:100px;font-size:10px;font-weight:800;background:<?= $sc['bg'] ?>;color:<?= $sc['color'] ?>;"><?= $proj['status'] ?></span>
              </span>
            </div>
            <div class="info-row">
              <span class="info-label">Deadline</span>
              <span class="info-val"><?= !empty($proj['deadline']) ? date('d M Y', strtotime($proj['deadline'])) : 'Not set' ?></span>
            </div>
            <div class="info-row">
              <span class="info-label">Sisa Time</span>
              <span class="info-val">
                <?php
                  if ($days_left > 7)      echo "<span class='days-badge days-ok'>$days_left Days Left</span>";
                  elseif ($days_left > 0)  echo "<span class='days-badge days-warn'>$days_left Days Left</span>";
                  elseif ($days_left == 0) echo "<span class='days-badge days-today'>Today!</span>";
                  else                     echo "<span class='days-badge days-late'>".abs($days_left)." Days Overdue</span>";
                ?>
              </span>
            </div>
            <div class="info-row">
              <span class="info-label">Amount Anggota</span>
              <span class="info-val"><?= count($team_ids) ?> Orang</span>
            </div>
            <div class="info-row">
              <span class="info-label">Created At</span>
              <span class="info-val"><?= !empty($proj['created_at']) ? date('d M Y', strtotime($proj['created_at'])) : '-' ?></span>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-head">
            <div class="card-icon">🧑‍💼</div>
            <div class="card-title">Tim Saat Ini (<?= count($team_ids) ?>)</div>
          </div>
          <div class="card-body">
            <?php
              $team_res2 = mysqli_query($conn, "SELECT pa.emp_id, pa.role_in_project, e.emp_name FROM project_assignments pa JOIN employee e ON pa.emp_id=e.emp_id WHERE pa.project_id=$pid");
              if (mysqli_num_rows($team_res2) === 0):
            ?>
              <p style="font-size:13px;color:var(--text-soft);font-style:italic;">Not Yet ada anggota tim.</p>
            <?php else: while($t = mysqli_fetch_assoc($team_res2)): ?>
              <div class="team-pill">
                <div class="t-avatar"><?= strtoupper(substr($t['emp_name'],0,1)) ?></div>
                <div class="t-info">
                  <div class="t-name"><?= htmlspecialchars($t['emp_name']) ?></div>
                  <div class="t-role"><?= htmlspecialchars($t['role_in_project'] ?: '—') ?></div>
                </div>
              </div>
            <?php endwhile; endif; ?>
          </div>
        </div>

      </div>
    </div>
  </form>

</div>
</body>
</html>
