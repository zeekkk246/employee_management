<?php 
require_once '../koneksi.php'; 

// Handle status update
if (isset($_GET['status_update']) && isset($_GET['abs_id'])) {
    $new_status = mysqli_real_escape_string($conn, $_GET['status_update']);
    $abs_id     = mysqli_real_escape_string($conn, $_GET['abs_id']);
    mysqli_query($conn, "UPDATE absence SET status='$new_status' WHERE absence_id='$abs_id'");
    header("Location: index.php?msg=Status absensi berhasil diperbarui.");
    exit;
}
// Auto-Alpha: mark yesterday absent as alpha
$yesterday = date('Y-m-d', strtotime('-1 day'));
$check_missing = mysqli_query($conn, "SELECT e.emp_id FROM employee e 
    LEFT JOIN absence a ON e.emp_id = a.emp_id AND a.absence_date = '$yesterday'
    WHERE a.absence_id IS NULL AND e.status = 'active'");
while ($m = mysqli_fetch_assoc($check_missing)) {
    $mid = $m['emp_id'];
    mysqli_query($conn, "INSERT INTO absence (emp_id, absence_date, type, status, reason) VALUES ('$mid', '$yesterday', 'alpha', 'approved', 'Sistem: Tanpa Keterangan (Alpha)')");
}

// Quick mark present
if (isset($_POST['mark_attend'])) {
    $emp_id = mysqli_real_escape_string($conn, $_POST['emp_id']);
    $now    = date('H:i:s');
    $type   = 'present';
    $late   = 0;
    if (strtotime($now) > strtotime("07:00:00")) {
        $type = 'late';
        $late = round((strtotime($now) - strtotime("07:00:00")) / 60);
    }
    mysqli_query($conn, "INSERT INTO absence (emp_id, absence_date, checkin_time, late_minutes, type, status) VALUES ('$emp_id', CURDATE(), '$now', '$late', '$type', 'approved')");
    header("Location: index.php?msg=Kehadiran berhasil dicatat.");
    exit;
}

// Fetch all departments
$dept_res = mysqli_query($conn, "SELECT dept_id, dept_name FROM department ORDER BY dept_name ASC");
$departments = [];
while ($d = mysqli_fetch_assoc($dept_res)) $departments[] = $d;

// Fetch all employees with today's attendance
$search = isset($_GET['search_abs']) ? mysqli_real_escape_string($conn, $_GET['search_abs']) : '';
$where  = $search ? "AND e.emp_name LIKE '%$search%'" : '';
$all_res = mysqli_query($conn, "SELECT e.emp_id, e.emp_name, e.dept_id, p.position_name,
    a.absence_id, a.type, a.status, a.reason, a.checkin_time, a.late_minutes
    FROM employee e
    LEFT JOIN positions p ON e.position_id = p.position_id
    LEFT JOIN absence a   ON e.emp_id = a.emp_id AND a.absence_date = CURDATE()
    WHERE e.status = 'active' $where
    ORDER BY e.dept_id, e.emp_name ASC");

// Group by dept_id
$by_dept = [];
while ($row = mysqli_fetch_assoc($all_res)) {
    $by_dept[$row['dept_id']][] = $row;
}

// Build summary stats per dept
function dept_stats($rows) {
    $total   = count($rows);
    $present = 0; $late = 0; $absent = 0; $other = 0;
    foreach ($rows as $r) {
        if (!$r['type'])             $absent++;
        elseif ($r['type']==='present') $present++;
        elseif ($r['type']==='late')    $late++;
        else                            $other++;
    }
    return compact('total','present','late','absent','other');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Attendance Data — EMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --maroon:#7B1D2F; --maroon-dark:#521525; --maroon-mid:#8E233A; --maroon-light:#B85572;
      --maroon-ghost:rgba(123,29,47,0.07);
      --cream:#FDF8F3; --cream-mid:#F5ECE2; --cream-dark:#EEDED0; --cream-border:#E0CFBE;
      --white:#FFFFFF;
      --text-dark:#2B1510; --text-mid:#5A3525; --text-soft:#9A7060; --text-muted:#C0A898;
      --on-maroon:rgba(255,255,255,0.92); --on-maroon-dim:rgba(255,255,255,0.58);
      --shadow-sm:0 2px 8px rgba(82,21,37,0.10);
      --shadow-md:0 6px 24px rgba(82,21,37,0.14);
      --shadow-lg:0 12px 40px rgba(82,21,37,0.20);
      --radius:18px;
    }
    *{margin:0;padding:0;box-sizing:border-box;}
    body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--cream);color:var(--text-dark);min-height:100vh;animation:pageIn 0.5s ease;}
    @keyframes pageIn{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}

    /* NAVBAR */
    .navbar{background:var(--maroon-dark);padding:0 48px;height:72px;display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:100;box-shadow:0 2px 20px rgba(0,0,0,0.2);}
    .brand-name{font-size:17px;font-weight:800;color:white;letter-spacing:-0.4px;}
    .nav-links{display:flex;gap:6px;}
    .nav-links a{padding:8px 18px;border-radius:10px;color:rgba(255,255,255,0.6);text-decoration:none;font-size:13px;font-weight:500;transition:.3s;}
    .nav-links a:hover{color:white;background:rgba(255,255,255,0.10);}
    .nav-links a.active{color:white;background:rgba(255,255,255,0.16);font-weight:600;}
    .user-badge{font-size:9px;font-weight:800;text-transform:uppercase;padding:2px 8px;border-radius:6px;}

    /* HERO */
    .page-hero{background:linear-gradient(135deg,var(--maroon-dark) 0%,var(--maroon) 55%,var(--maroon-light) 100%);padding:44px 0 80px;position:relative;overflow:hidden;}
    .page-hero::before{content:'';position:absolute;border-radius:50%;width:460px;height:460px;top:-130px;right:-80px;background:rgba(255,255,255,0.05);}
    .page-hero::after{content:'';position:absolute;border-radius:50%;width:200px;height:200px;bottom:-60px;left:32%;background:rgba(255,255,255,0.04);}
    .hero-inner{max-width:1200px;margin:0 auto;padding:0 28px;position:relative;z-index:1;display:flex;justify-content:space-between;align-items:flex-end;}
    .hero-title{font-size:28px;font-weight:800;color:white;letter-spacing:-0.6px;}
    .hero-sub{font-size:13px;color:var(--on-maroon-dim);margin-top:6px;}

    /* CONTENT */
    .content-wrap{max-width:1200px;margin:-48px auto 0;padding:0 28px 60px;position:relative;z-index:10;}

    .alert-success{background:rgba(255,255,255,0.95);color:#3A7D44;padding:13px 18px;border-radius:10px;margin-bottom:20px;font-size:13px;font-weight:600;border:1px solid #BFE0C5;box-shadow:var(--shadow-sm);}

    /* FILTER BAR */
    .filter-bar{background:white;border:1px solid var(--cream-border);border-radius:14px;padding:16px 20px;margin-bottom:28px;display:flex;align-items:center;justify-content:space-between;gap:12px;box-shadow:var(--shadow-sm);}
    .filter-bar form{display:flex;align-items:center;gap:8px;}
    .filter-bar input{padding:9px 14px;border:1.5px solid var(--cream-border);border-radius:8px;font-size:13px;color:var(--text-dark);background:var(--cream);font-family:inherit;outline:none;transition:.2s;}
    .filter-bar input:focus{border-color:var(--maroon-light);background:white;}

    /* DEPT SECTION */
    .dept-section{margin-bottom:32px;}
    .dept-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;}
    .dept-title-wrap{display:flex;align-items:center;gap:12px;}
    .dept-icon{width:40px;height:40px;border-radius:12px;background:linear-gradient(135deg,var(--maroon-dark),var(--maroon-mid));display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;}
    .dept-name{font-size:16px;font-weight:800;color:var(--text-dark);letter-spacing:-0.3px;}
    .dept-count{font-size:12px;color:var(--text-soft);font-weight:500;}

    /* STAT PILLS */
    .stat-pills{display:flex;gap:8px;flex-wrap:wrap;}
    .stat-pill{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:20px;font-size:11.5px;font-weight:700;}
    .stat-pill.hadir{background:#DCFCE7;color:#15803D;border:1px solid #86EFAC;}
    .stat-pill.terlambat{background:#FFF7ED;color:#C2410C;border:1px solid #FED7AA;}
    .stat-pill.belum{background:#F3F4F6;color:#374151;border:1px solid #D1D5DB;}
    .stat-pill.lain{background:#DBEAFE;color:#1D4ED8;border:1px solid #93C5FD;}

    /* TABLE */
    .table-wrap{background:var(--white);border:1px solid var(--cream-border);border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow-md);}
    table{width:100%;border-collapse:collapse;}
    thead tr{background:linear-gradient(90deg,var(--maroon-dark),var(--maroon-mid));}
    th{padding:12px 16px;text-align:left;font-size:10.5px;font-weight:700;color:rgba(255,255,255,0.82);text-transform:uppercase;letter-spacing:0.7px;}
    td{padding:13px 16px;font-size:13px;color:var(--text-mid);border-bottom:1px solid var(--cream-mid);}
    tbody tr:last-child td{border-bottom:none;}
    tbody tr{transition:background .15s;}
    tbody tr:hover td{background:var(--maroon-ghost);}
    .num-col{color:var(--maroon-mid);font-size:12px;font-weight:700;}

    /* BADGES */
    .badge{display:inline-block;padding:3px 11px;border-radius:20px;font-size:11px;font-weight:700;}
    .badge.approved{background:#DCFCE7;color:#15803D;border:1px solid #86EFAC;}
    .badge.rejected{background:#FDF0F0;color:#B85050;border:1px solid #F0CECE;}
    .badge.pending{background:#FEF9C3;color:#854D0E;border:1px solid #FDE68A;}
    .badge.present{background:#DCFCE7;color:#15803D;border:1px solid #86EFAC;}
    .badge.sick{background:#FDF0F0;color:#B85050;border:1px solid #F0CECE;}
    .badge.permission{background:#DBEAFE;color:#1D4ED8;border:1px solid #93C5FD;}
    .badge.alpha{background:#F3E8FF;color:#7E22CE;border:1px solid #D8B4FE;}
    .badge.late{background:#FFF7ED;color:#C2410C;border:1px solid #FED7AA;}

    /* BUTTONS */
    .btn{display:inline-flex;align-items:center;padding:5px 13px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;border:none;cursor:pointer;transition:all .17s;font-family:'Plus Jakarta Sans',sans-serif;}
    .btn-save{background:#15803D;color:white;}
    .btn-save:hover{background:#166534;}
    .btn-primary{background:linear-gradient(135deg,var(--maroon-mid),var(--maroon-dark));color:white;padding:9px 22px;font-size:13px;box-shadow:0 3px 10px rgba(123,29,47,0.30);}
    .btn-primary:hover{box-shadow:0 5px 16px rgba(123,29,47,0.40);transform:translateY(-1px);}
    .btn-edit{background:var(--cream-mid);color:var(--text-mid);border:1px solid var(--cream-border);}
    .btn-edit:hover{background:var(--cream-dark);}
    .btn-sm{padding:4px 10px;}

    /* COLLAPSE TOGGLE */
    .toggle-btn{background:none;border:1.5px solid var(--cream-border);border-radius:8px;padding:5px 12px;font-size:12px;font-weight:600;color:var(--text-soft);cursor:pointer;transition:.2s;font-family:inherit;}
    .toggle-btn:hover{background:var(--cream-mid);color:var(--text-dark);}

    /* EMPTY STATE */
    .empty-row td{text-align:center;padding:30px;color:var(--text-soft);font-style:italic;}

    /* DIVIDER */
    .section-label{font-size:12px;font-weight:700;color:var(--text-muted);letter-spacing:1px;text-transform:uppercase;margin-bottom:20px;padding-top:8px;}
  </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
  <div style="display:flex;align-items:center;gap:12px;">
    <div style="width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,0.14);border:1px solid rgba(255,255,255,0.22);display:flex;align-items:center;justify-content:center;">
      <span style="color:white;font-weight:800;font-size:13px;">E</span>
    </div>
    <span class="brand-name">Employee Management System</span>
  </div>
  <div style="display:flex;align-items:center;gap:24px;">
    <div class="nav-links">
      <?php
        $role = $_SESSION['admin_role'];
        $allowed_logs = is_allowed($role, 'admin/logs.php');
        $navs = [
          ['url'=>'../index.php',           'path'=>'index.php',            'name'=>'Dashboard'],
          ['url'=>'../employee/index.php',   'path'=>'employee/index.php',   'name'=>'Employees'],
          ['url'=>'../department/index.php', 'path'=>'department/index.php', 'name'=>'Departments'],
          ['url'=>'index.php',              'path'=>'absensi/index.php',    'name'=>'Attendance', 'active'=>true],
          ['url'=>'../pengeluaran/index.php','path'=>'pengeluaran/index.php','name'=>'Expenses'],
          ['url'=>'../laporan/index.php',    'path'=>'laporan/index.php',    'name'=>'Reports'],
          ['url'=>'../projects/index.php',   'path'=>'projects/index.php',   'name'=>'Projects'],
        ];
        foreach($navs as $n):
          $ok = is_allowed($role, $n['path']);
      ?>
        <a href="<?= $ok ? $n['url'] : '#' ?>" class="<?= ($n['active']??false)?'active':'' ?>" style="<?= !$ok?'opacity:0.4;cursor:not-allowed;':'' ?>">
          <?= $n['name'] ?> <?= !$ok?'🔒':'' ?>
        </a>
      <?php endforeach; ?>
      <a href="<?= $allowed_logs ? '../admin/logs.php' : '#' ?>" style="<?= !$allowed_logs?'opacity:0.4;cursor:not-allowed;':'' ?>">
        Logs <?= !$allowed_logs?'🔒':'' ?>
      </a>
    </div>
    <div style="display:flex;align-items:center;gap:20px;border-left:1px solid rgba(255,255,255,0.15);padding-left:24px;">
      <div style="text-align:right;">
        <div style="font-size:14px;font-weight:800;color:#FFFFFF;line-height:1;"><?= $_SESSION['admin_name'] ?></div>
        <div style="margin-top:4px;display:flex;justify-content:flex-end;">
          <span class="user-badge" style="background:<?= (($_SESSION['admin_role']??'')==='admin'?'#FFD9A0':'#DCFCE7') ?>;color:<?= (($_SESSION['admin_role']??'')==='admin'?'#7B1D2F':'#15803D') ?>;">
            <?= strtoupper($_SESSION['admin_role']??'USER') ?>
          </span>
        </div>
      </div>
      <div style="width:38px;height:38px;border-radius:12px;background:rgba(255,255,255,0.14);border:1px solid rgba(255,255,255,0.25);display:flex;align-items:center;justify-content:center;color:white;font-weight:800;font-size:14px;">
        <?= strtoupper(substr($_SESSION['admin_name']??'A',0,1)) ?>
      </div>
      <a href="../logout.php" title="Logout" style="width:34px;height:34px;border-radius:10px;background:rgba(184,85,114,0.15);color:#FFB6C1;display:flex;align-items:center;justify-content:center;text-decoration:none;transition:.2s;">
        <svg style="width:18px;height:18px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
      </a>
    </div>
  </div>
</div>

<!-- HERO -->
<div class="page-hero">
  <div class="hero-inner">
    <div>
      <div class="hero-title">Attendance Harian</div>
      <div class="hero-sub">Data kehadiran karyawan dikelompokkan per departemen — <?= date('l, d F Y') ?></div>
    </div>
    <div>
      <a href="tambah.php" class="btn btn-primary">+ Catat Attendance</a>
    </div>
  </div>
</div>

<!-- CONTENT -->
<div class="content-wrap">

  <?php if(isset($_GET['msg'])): ?>
    <div class="alert-success">✓ <?= htmlspecialchars($_GET['msg']) ?></div>
  <?php endif; ?>

  <!-- FILTER BAR -->
  <div class="filter-bar">
    <form method="GET" style="display:flex;align-items:center;gap:8px;">
      <input type="text" name="search_abs" placeholder="🔍  Cari nama karyawan..." value="<?= htmlspecialchars($_GET['search_abs']??'') ?>">
      <button type="submit" class="btn btn-primary" style="padding:9px 18px;">Cari</button>
      <?php if($search): ?>
        <a href="index.php" class="btn btn-edit" style="padding:9px 14px;">✕ Reset</a>
      <?php endif; ?>
    </form>
    <div style="font-size:13px;color:var(--text-soft);font-weight:500;">
      Menampilkan <strong style="color:var(--text-dark);"><?= array_sum(array_map('count',$by_dept)) ?></strong> karyawan dari <strong style="color:var(--text-dark);"><?= count($by_dept) ?></strong> departemen
    </div>
  </div>

  <?php if(empty($by_dept)): ?>
    <div class="table-wrap" style="padding:48px;text-align:center;color:var(--text-soft);font-style:italic;">
      Tidak ada data yang ditemukan.
    </div>
  <?php endif; ?>

  <?php
  // Department emoji map
  $dept_emojis = ['🏢','💼','🖥️','📊','🔧','🎨','📣','💰','🏥','⚙️'];
  $ei = 0;
  foreach ($departments as $dept):
    $did   = $dept['dept_id'];
    $dname = $dept['dept_name'];
    if (empty($by_dept[$did])) continue;
    $rows  = $by_dept[$did];
    $stats = dept_stats($rows);
    $emoji = $dept_emojis[$ei % count($dept_emojis)];
    $ei++;
  ?>
  <div class="dept-section" id="dept-<?= $did ?>">
    <div class="dept-header">
      <div class="dept-title-wrap">
        <div class="dept-icon"><?= $emoji ?></div>
        <div>
          <div class="dept-name"><?= htmlspecialchars($dname) ?></div>
          <div class="dept-count"><?= $stats['total'] ?> karyawan aktif</div>
        </div>
      </div>
      <div style="display:flex;align-items:center;gap:12px;">
        <div class="stat-pills">
          <span class="stat-pill hadir">✓ <?= $stats['present'] ?> Present</span>
          <span class="stat-pill terlambat">⏰ <?= $stats['late'] ?> Terlambat</span>
          <span class="stat-pill belum">– <?= $stats['absent'] ?> Not Yet</span>
          <?php if($stats['other'] > 0): ?>
          <span class="stat-pill lain">📋 <?= $stats['other'] ?> Lainnya</span>
          <?php endif; ?>
        </div>
        <button class="toggle-btn" onclick="toggleDept('tbody-<?= $did ?>', this)">Sembunyikan ▲</button>
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Name Employees</th>
            <th>Position</th>
            <th>Check-in</th>
            <th>Status Kehadiran</th>
            <th>Notes</th>
            <th>Approval</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="tbody-<?= $did ?>">
          <?php $no = 1; foreach($rows as $row): ?>
          <tr>
            <td class="num-col"><?= $no++ ?></td>
            <td style="font-weight:600;"><?= htmlspecialchars($row['emp_name']) ?></td>
            <td style="color:var(--text-soft);"><?= htmlspecialchars($row['position_name']??'-') ?></td>
            <td style="color:var(--text-soft);font-weight:700;">
              <?= $row['checkin_time'] ? date('H:i', strtotime($row['checkin_time'])) : '--:--' ?>
            </td>
            <td>
              <?php if(!$row['type']): ?>
                <span style="color:var(--text-muted);font-style:italic;font-size:12px;">Not Yet Absen</span>
              <?php elseif($row['type']==='present'): ?>
                <span style="color:#15803D;font-size:18px;font-weight:900;">✓</span>
              <?php elseif($row['type']==='late'): ?>
                <div style="display:flex;flex-direction:column;">
                  <span class="badge late">Terlambat</span>
                  <span style="font-size:10px;color:#B91C1C;font-weight:700;margin-top:2px;">+<?= format_time($row['late_minutes']) ?></span>
                </div>
              <?php else: ?>
                <span class="badge <?= $row['type'] ?>"><?= ucfirst($row['type']) ?></span>
              <?php endif; ?>
            </td>
            <td style="color:var(--text-soft);font-size:12px;"><?= htmlspecialchars($row['reason']??'-') ?></td>
            <td>
              <?php if($row['status']): ?>
                <span class="badge <?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span>
              <?php else: ?>
                <span style="color:var(--text-muted);">-</span>
              <?php endif; ?>
            </td>
            <td>
              <div style="display:flex;gap:5px;align-items:center;flex-wrap:wrap;">
                <?php if(!$row['type']): ?>
                  <form method="POST" style="margin:0;">
                    <input type="hidden" name="emp_id" value="<?= $row['emp_id'] ?>">
                    <button type="submit" name="mark_attend" class="btn btn-save btn-sm">Present</button>
                  </form>
                  <a href="tambah.php?emp_id=<?= $row['emp_id'] ?>" class="btn btn-edit btn-sm">Lainnya</a>
                <?php else: ?>
                  <?php if($row['status']==='pending'): ?>
                    <a href="?status_update=approved&abs_id=<?= $row['absence_id'] ?>" class="btn btn-sm" style="background:#DCFCE7;color:#15803D;border:1px solid #86EFAC;">✓</a>
                    <a href="?status_update=rejected&abs_id=<?= $row['absence_id'] ?>" class="btn btn-sm" style="background:#FDF0F0;color:#B85050;border:1px solid #F0CECE;">✕</a>
                  <?php endif; ?>
                  <a href="edit.php?id=<?= $row['absence_id'] ?>" class="btn btn-edit btn-sm">Edit</a>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php endforeach; ?>

</div>

<script>
function toggleDept(tbodyId, btn) {
  const tbody = document.getElementById(tbodyId);
  const wrap  = tbody.closest('.table-wrap');
  if (tbody.style.display === 'none') {
    tbody.style.display = '';
    wrap.style.display  = '';
    btn.textContent = 'Sembunyikan ▲';
  } else {
    tbody.style.display = 'none';
    btn.textContent = 'Tampilkan ▼';
  }
}
</script>

<?php include "../deadpool.php"; ?>
</body>
</html>
