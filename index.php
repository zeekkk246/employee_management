<?php
require_once 'koneksi.php';

/* ── DATA QUERIES ── */
$total_emp  = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM employee"))[0];
$total_dept = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM department"))[0];
$total_abs  = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM absence WHERE MONTH(absence_date)=MONTH(NOW())"))[0];
$aktif_proj = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM projects WHERE status IN('Planning','Ongoing')"))[0];
$over_proj  = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM projects WHERE status='Overdue'"))[0];
$hadir_hari = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM absence WHERE absence_date=CURDATE() AND type='present'"))[0];

/* Chart data */
$abs_rows=[]; $r=mysqli_query($conn,"SELECT MONTHNAME(absence_date) as bulan,COUNT(CASE WHEN type='present' THEN 1 END) as hadir,COUNT(CASE WHEN type='permission' THEN 1 END) as izin,COUNT(CASE WHEN type='alpha' THEN 1 END) as alpha FROM absence WHERE absence_date>=DATE_SUB(CURDATE(),INTERVAL 6 MONTH) GROUP BY MONTH(absence_date),MONTHNAME(absence_date) ORDER BY MONTH(absence_date)");
while($x=mysqli_fetch_assoc($r)) $abs_rows[]=$x;

$proj_rows=[]; $r=mysqli_query($conn,"SELECT status,COUNT(*) as total FROM projects GROUP BY status");
while($x=mysqli_fetch_assoc($r)) $proj_rows[]=$x;

$exp_rows=[]; $r=mysqli_query($conn,"SELECT MONTHNAME(expense_date) as bulan,SUM(amount) as total FROM office_expenses WHERE expense_date>=DATE_SUB(CURDATE(),INTERVAL 6 MONTH) GROUP BY MONTH(expense_date),MONTHNAME(expense_date) ORDER BY MONTH(expense_date)");
while($x=mysqli_fetch_assoc($r)) $exp_rows[]=$x;

$dept_rows=[]; $r=mysqli_query($conn,"SELECT d.dept_name,COUNT(e.emp_id) as total FROM department d LEFT JOIN employee e ON d.dept_id=e.dept_id GROUP BY d.dept_id ORDER BY total DESC LIMIT 8");
while($x=mysqli_fetch_assoc($r)) $dept_rows[]=$x;

$proj_list=[]; $r=mysqli_query($conn,"SELECT p.project_name,p.status,p.deadline,COUNT(pa.emp_id) as tim FROM projects p LEFT JOIN project_assignments pa ON p.project_id=pa.project_id GROUP BY p.project_id ORDER BY p.created_at DESC LIMIT 6");
while($x=mysqli_fetch_assoc($r)) $proj_list[]=$x;

$top_emp=[]; $r=mysqli_query($conn,"SELECT e.emp_name,pos.position_name,e.photo,COUNT(a.absence_id) as total_hadir FROM employee e JOIN positions pos ON e.position_id=pos.position_id JOIN absence a ON e.emp_id=a.emp_id WHERE a.type='present' AND MONTH(a.absence_date)=MONTH(CURDATE()) AND YEAR(a.absence_date)=YEAR(CURDATE()) GROUP BY e.emp_id ORDER BY total_hadir DESC LIMIT 5");
while($x=mysqli_fetch_assoc($r)) $top_emp[]=$x;

/* Login notif */
$show_notif=false;
if(isset($_SESSION['login_notif'])&&$_SESSION['login_notif']===true){
  $show_notif=true; unset($_SESSION['login_notif']);
  $today_abs=mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(type='present') as hadir,SUM(type='sick') as sakit,SUM(type='permission') as izin,SUM(type='alpha') as alpha FROM absence WHERE absence_date=CURDATE()"));
  $tasks_res=mysqli_query($conn,"SELECT t.*,e.emp_name FROM employee_tasks t JOIN employee e ON t.emp_id=e.emp_id WHERE t.status='Pending' ORDER BY t.deadline_date ASC LIMIT 10");
}

$sc=['Planning'=>['#DBEAFE','#1E40AF'],'Ongoing'=>['#FEF3C7','#92400E'],'Finished'=>['#D1FAE5','#065F46'],'Overdue'=>['#FEE2E2','#B91C1C']];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard — EMS</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
:root{--m:#7B1D2F;--md:#521525;--mm:#8E233A;--ml:#B85572;--mg:rgba(123,29,47,.07);--cr:#FDF8F3;--cm:#F5ECE2;--cd:#EEDED0;--cb:#E0CFBE;--w:#fff;--td:#2B1510;--tm:#5A3525;--ts:#9A7060;--ss:0 2px 8px rgba(82,21,37,.10);--sm:0 6px 24px rgba(82,21,37,.14);--sl:0 12px 40px rgba(82,21,37,.20)}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--cr);color:var(--td);min-height:100vh}
/* NAV */
.navbar{background:var(--md);padding:0 48px;height:72px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:99;box-shadow:0 2px 20px rgba(82,21,37,.4)}
.brand-name{font-size:17px;font-weight:800;color:#fff;letter-spacing:-.4px}
.nav-links{display:flex;gap:6px}
.nav-links a{padding:8px 18px;border-radius:10px;font-size:13px;font-weight:500;color:rgba(255,255,255,.55);text-decoration:none;transition:.3s;position:relative}
.nav-links a:hover{color:#fff;background:rgba(255,255,255,.06)}
.nav-links a.active{color:#fff;background:rgba(255,255,255,.12);font-weight:700}
.nav-links a.active::after{content:'';position:absolute;bottom:5px;left:50%;transform:translateX(-50%);width:12px;height:2.5px;background:#FFD9A0;border-radius:4px}
/* HERO */
.hero{background:linear-gradient(135deg,var(--md) 0%,var(--m) 55%,var(--ml) 100%);padding:44px 0 88px;position:relative;overflow:hidden}
.hero::before{content:'';position:absolute;border-radius:50%;width:500px;height:500px;top:-140px;right:-100px;background:rgba(255,255,255,.05)}
.hero-inner{max-width:1140px;margin:0 auto;padding:0 28px;position:relative;z-index:1}
.hero-title{font-size:28px;font-weight:800;color:#fff;letter-spacing:-.6px}
.hero-sub{font-size:13px;color:rgba(255,255,255,.6);margin-top:6px}
.filter-btns{display:flex;gap:8px;margin-top:18px}
.filter-btn{padding:7px 16px;border-radius:8px;border:1px solid rgba(255,255,255,.3);background:rgba(255,255,255,.1);color:rgba(255,255,255,.85);font-size:12px;font-weight:700;cursor:pointer;transition:.2s;font-family:inherit}
.filter-btn:hover,.filter-btn.active{background:rgba(255,255,255,.25);color:#fff;border-color:rgba(255,255,255,.5)}
/* BODY */
.body-wrap{max-width:1140px;margin:-52px auto 0;padding:0 28px 60px;position:relative;z-index:10}
/* STATS */
.stats{display:grid;grid-template-columns:repeat(6,1fr);gap:14px;margin-bottom:28px}
.stat-card{background:var(--w);border:1px solid var(--cb);border-radius:16px;padding:20px 18px;display:flex;align-items:center;gap:14px;box-shadow:var(--sm);transition:.2s;text-decoration:none;color:inherit;cursor:pointer}
.stat-card:hover{transform:translateY(-3px);box-shadow:var(--sl);border-color:var(--m)}
.stat-icon{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;box-shadow:0 4px 14px rgba(123,29,47,.25)}
.stat-num{font-size:26px;font-weight:800;color:var(--md);letter-spacing:-1px;line-height:1}
.stat-label{font-size:10px;color:var(--ts);text-transform:uppercase;letter-spacing:.7px;font-weight:600;margin-top:4px}
.card-link{font-size:11px;font-weight:700;color:var(--m);text-decoration:none;padding:4px 10px;border-radius:6px;border:1px solid var(--cb);background:var(--cm);transition:.2s}
.card-link:hover{background:var(--cd);color:var(--md)}
/* CARDS */
.card{background:var(--w);border:1px solid var(--cb);border-radius:20px;box-shadow:var(--sm);overflow:hidden}
.card-head{padding:20px 24px;border-bottom:1px solid var(--cd);display:flex;align-items:center;justify-content:space-between}
.card-title{font-size:14px;font-weight:800;color:var(--md)}
.card-body{padding:20px 24px}
/* CHART ROWS */
.chart-row{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px}
.chart-box{height:280px;position:relative}
/* TABLE */
table{width:100%;border-collapse:collapse}
th{padding:11px 14px;font-size:10px;font-weight:700;color:rgba(255,255,255,.82);text-transform:uppercase;letter-spacing:.6px;text-align:left}
thead tr{background:linear-gradient(90deg,var(--md),var(--mm))}
td{padding:13px 14px;font-size:13px;color:var(--tm);border-bottom:1px solid var(--cm)}
tbody tr:last-child td{border-bottom:none}
tbody tr:hover td{background:var(--mg)}
.pill{padding:3px 10px;border-radius:20px;font-size:10px;font-weight:800;display:inline-block}
/* TOP EMP */
.emp-row{display:flex;align-items:center;gap:14px;padding:12px 0;border-bottom:1px solid var(--cd)}
.emp-row:last-child{border-bottom:none}
.emp-av{width:40px;height:40px;border-radius:12px;background:var(--m);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:15px;flex-shrink:0}
.emp-av img{width:100%;height:100%;object-fit:cover;border-radius:12px}
/* NOTIF */
.notif-overlay{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(43,21,16,.6);display:flex;align-items:center;justify-content:center;z-index:9999;backdrop-filter:blur(4px);opacity:0;visibility:hidden;transition:.3s}
.notif-overlay.show{opacity:1;visibility:visible}
.notif-modal{background:var(--w);width:560px;max-width:90%;border-radius:24px;box-shadow:var(--sl);overflow:hidden;transform:scale(.95);transition:.3s}
.notif-overlay.show .notif-modal{transform:scale(1)}
.notif-header{background:linear-gradient(135deg,var(--md),var(--mm));padding:20px 24px;color:#fff;display:flex;justify-content:space-between;align-items:center}
.notif-close{background:rgba(255,255,255,.2);border:none;width:28px;height:28px;border-radius:8px;color:#fff;cursor:pointer;font-size:16px}
.notif-body{padding:24px;max-height:70vh;overflow-y:auto}
.notif-abs-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-top:12px}
.notif-abs-card{border:1px solid var(--cb);border-radius:12px;padding:12px;text-align:center;background:var(--cm)}
.notif-abs-num{font-size:24px;font-weight:800;margin-top:4px}
.task-item{border-left:3px solid var(--mm);background:var(--cm);padding:12px 14px;border-radius:0 8px 8px 0;margin-bottom:8px}
@keyframes pageIn{0%{opacity:0;transform:translateY(10px)}100%{opacity:1;transform:none}}
.body-wrap{animation:pageIn .6s cubic-bezier(.23,1,.32,1)}
@media(max-width:900px){.stats{grid-template-columns:repeat(3,1fr)}.chart-row{grid-template-columns:1fr}}
@media(max-width:600px){.stats{grid-template-columns:repeat(2,1fr)}}



</style>
</head>
<body>

<?php if(isset($_SESSION['login_notif_msg'])): ?>
<div id="ln" style="position:fixed;top:24px;left:50%;transform:translateX(-50%);z-index:10000;background:linear-gradient(135deg,var(--mm),var(--md));color:#fff;padding:16px 32px;border-radius:16px;box-shadow:0 10px 30px rgba(0,0,0,.2);display:flex;align-items:center;gap:12px">
  <div style="width:32px;height:32px;border-radius:10px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center">👋</div>
  <div style="font-weight:700;font-size:14px"><?= $_SESSION['login_notif_msg'] ?></div>
</div>
<script>setTimeout(()=>{const e=document.getElementById('ln');if(e){e.style.opacity=0;e.style.transition='opacity .5s';setTimeout(()=>e.remove(),500)}},4000)</script>
<?php unset($_SESSION['login_notif_msg']); endif; ?>

<!-- NAVBAR -->
<div class="navbar">
  <span class="brand-name">Employee Management System</span>
  <div style="display:flex;align-items:center;gap:24px">
    <nav class="nav-links">
    <?php
      $role=$_SESSION['admin_role'];
      $navs=[['url'=>'index.php','name'=>'Dashboard'],['url'=>'employee/index.php','name'=>'Employees'],['url'=>'department/index.php','name'=>'Departments'],['url'=>'absensi/index.php','name'=>'Attendance'],['url'=>'pengeluaran/index.php','name'=>'Expenses'],['url'=>'laporan/index.php','name'=>'Reports'],['url'=>'projects/index.php','name'=>'Projects'],['url'=>'admin/logs.php','name'=>'Logs','admin_only'=>true]];
      foreach($navs as $item):
        $allowed=is_allowed($role,$item['url']);
        $active=($item['url']==='index.php')?basename($_SERVER['PHP_SELF'])==='index.php':strpos($_SERVER['PHP_SELF'],$item['url'])!==false;
    ?><a href="<?=$allowed?$item['url']:'#'?>" class="<?=$active?'active':''?>" style="<?=!$allowed?'opacity:.4;cursor:not-allowed':''?>"><?=$item['name']?> <?=!$allowed?'🔒':''?></a>
    <?php endforeach; ?>
    </nav>
    <div style="display:flex;align-items:center;gap:16px;border-left:1px solid rgba(255,255,255,.15);padding-left:20px">
      <div style="text-align:right">
        <div style="font-size:14px;font-weight:800;color:#fff"><?=$_SESSION['admin_name']?></div>
        <span style="font-size:9px;font-weight:800;text-transform:uppercase;padding:2px 8px;border-radius:6px;background:<?=(($_SESSION['admin_role']??'')==='admin'?'#FFD9A0':'#DCFCE7')?>;color:<?=(($_SESSION['admin_role']??'')==='admin'?'#7B1D2F':'#15803D')?>"><?=strtoupper($_SESSION['admin_role']??'USER')?></span>
      </div>
      <div style="width:38px;height:38px;border-radius:12px;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.25);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:14px"><?=strtoupper(substr($_SESSION['admin_name']??'A',0,1))?></div>
      <a href="logout.php" style="width:34px;height:34px;border-radius:10px;background:rgba(184,85,114,.15);color:#FFB6C1;display:flex;align-items:center;justify-content:center;text-decoration:none">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
      </a>
    </div>
  </div>
</div>

<!-- HERO -->
<div class="hero">
  <div class="hero-inner">
    <div class="hero-title">Dashboard</div>
    <div class="hero-sub"><?=date('l, d F Y')?> &nbsp;—&nbsp; Selamat datang, <?=$_SESSION['admin_name']?>.</div>
    <div class="filter-btns">
      <button class="filter-btn active" onclick="setRange(1,this)">This Month</button>
      <button class="filter-btn" onclick="setRange(3,this)">3 Bulan</button>
      <button class="filter-btn" onclick="setRange(6,this)">6 Bulan</button>
    </div>
  </div>
</div>

<!-- BODY -->
<div class="body-wrap">

<!-- STAT CARDS -->
<div class="stats">
  <?php
  $cards=[
    ['👥','Total Employees',$total_emp,'background:linear-gradient(135deg,#7B1D2F,#B85572)','employee/index.php'],
    ['🏢','Total Departments',$total_dept,'background:linear-gradient(135deg,#1E40AF,#60A5FA)','department/index.php'],
    ['📋','Monthly Attendance',$total_abs,'background:linear-gradient(135deg,#065F46,#34D399)','absensi/index.php'],
    ['🚀','Active Projects',$aktif_proj,'background:linear-gradient(135deg,#92400E,#FBBF24)','projects/index.php'],
    ['⚠️','Overdue Projects',$over_proj,'background:linear-gradient(135deg,#B91C1C,#F87171)','projects/index.php'],
    ['✅','Present Today',$hadir_hari,'background:linear-gradient(135deg,#3730A3,#818CF8)','absensi/index.php'],
  ];
  foreach($cards as [$ic,$lb,$nm,$bg,$url]):
    $ok=is_allowed($role,$url);
  ?>
  <a class="stat-card" href="<?=$ok?$url:'#'?>" style="<?=!$ok?'opacity:.6;cursor:not-allowed':''?>">
    <div class="stat-icon" style="<?=$bg?>"><?=$ic?></div>
    <div><div class="stat-num"><?=$nm?></div><div class="stat-label"><?=$lb?></div></div>
  </a>
  <?php endforeach; ?>
</div>

<!-- CHART ROW 1 -->
<div class="chart-row">
  <div class="card">
    <div class="card-head"><span class="card-title">📊 Absensi per Bulan</span><?php if(is_allowed($role,'absensi/index.php')): ?><a href="absensi/index.php" class="card-link">Lihat Semua →</a><?php endif; ?></div>
    <div class="card-body"><div class="chart-box"><canvas id="chartAbs"></canvas></div></div>
  </div>
  <div class="card">
    <div class="card-head"><span class="card-title">🎯 Distribusi Status Project</span><?php if(is_allowed($role,'projects/index.php')): ?><a href="projects/index.php" class="card-link">Lihat Semua →</a><?php endif; ?></div>
    <div class="card-body"><div class="chart-box"><canvas id="chartProj"></canvas></div></div>
  </div>
</div>

<!-- CHART ROW 2 -->
<div class="chart-row">
  <div class="card">
    <div class="card-head"><span class="card-title">💰 Tren Pengeluaran per Bulan</span><?php if(is_allowed($role,'pengeluaran/index.php')): ?><a href="pengeluaran/index.php" class="card-link">Lihat Semua →</a><?php endif; ?></div>
    <div class="card-body"><div class="chart-box"><canvas id="chartExp"></canvas></div></div>
  </div>
  <div class="card">
    <div class="card-head"><span class="card-title">🏢 Karyawan per Departments</span><?php if(is_allowed($role,'department/index.php')): ?><a href="department/index.php" class="card-link">Lihat Semua →</a><?php endif; ?></div>
    <div class="card-body"><div class="chart-box"><canvas id="chartDept"></canvas></div></div>
  </div>
</div>

<!-- BOTTOM ROW -->
<div class="chart-row" style="align-items:start">
  <!-- Project Table -->
  <div class="card">
    <div class="card-head"><span class="card-title">📁 Project Terbaru</span><?php if(is_allowed($role,'projects/index.php')): ?><a href="projects/index.php" class="card-link">Lihat Semua →</a><?php endif; ?></div>
    <table>
      <thead><tr><th>Name Project</th><th>Status</th><th>Tim</th><th>Deadline</th></tr></thead>
      <tbody>
      <?php foreach($proj_list as $p):
        $c=$sc[$p['status']]??['#F3F4F6','#374151'];
        $late=strtotime($p['deadline'])<time()&&$p['status']!=='Finished';
      ?>
        <tr style="cursor:pointer" onclick="location.href='projects/index.php'">
          <td style="font-weight:600;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?=htmlspecialchars($p['project_name'])?></td>
          <td><span class="pill" style="background:<?=$c[0]?>;color:<?=$c[1]?>"><?=$p['status']?></span></td>
          <td style="font-weight:700;color:var(--m)"><?=$p['tim']?></td>
          <td style="font-size:12px;color:<?=$late?'#B91C1C':'var(--tm)'?>;font-weight:<?=$late?'700':'400'?>"><?=date('d M Y',strtotime($p['deadline']))?><?=$late?' ⚠️':''?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Kehadiran Hari Ini per Departemen -->
  <?php
    $dept_abs_res = mysqli_query($conn, "SELECT d.dept_name, d.dept_id,
      SUM(CASE WHEN a.type='present' THEN 1 ELSE 0 END) as hadir,
      SUM(CASE WHEN a.type='late'    THEN 1 ELSE 0 END) as terlambat,
      SUM(CASE WHEN a.type IN('sick','permission','alpha') THEN 1 ELSE 0 END) as tidak_hadir,
      SUM(CASE WHEN a.absence_id IS NULL THEN 1 ELSE 0 END) as belum,
      COUNT(e.emp_id) as total
      FROM department d
      LEFT JOIN employee e ON d.dept_id=e.dept_id AND e.status='active'
      LEFT JOIN absence a ON e.emp_id=a.emp_id AND a.absence_date=CURDATE()
      GROUP BY d.dept_id ORDER BY d.dept_name ASC");
  ?>
  <div class="card">
    <div class="card-head"><span class="card-title">📅 Kehadiran Hari Ini per Departments</span><?php if(is_allowed($role,'absensi/index.php')): ?><a href="absensi/index.php" class="card-link">Kelola Absensi →</a><?php endif; ?></div>
    <table>
      <thead><tr><th>Departments</th><th style="text-align:center">✓ Present</th><th style="text-align:center">⏰ Late</th><th style="text-align:center">✗ Tidak</th><th style="text-align:center">– Not Yet</th></tr></thead>
      <tbody>
      <?php while($da=mysqli_fetch_assoc($dept_abs_res)): ?>
        <tr style="cursor:pointer" onclick="location.href='absensi/index.php#dept-<?=$da['dept_id']?>'">
          <td style="font-weight:700"><?=htmlspecialchars($da['dept_name'])?></td>
          <td style="text-align:center;font-weight:800;color:#15803D"><?=$da['hadir']?></td>
          <td style="text-align:center;font-weight:700;color:#C2410C"><?=$da['terlambat']?></td>
          <td style="text-align:center;font-weight:700;color:#B85050"><?=$da['tidak_hadir']?></td>
          <td style="text-align:center;font-size:12px;color:var(--ts)"><?=$da['belum']?></td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

</div><!-- /body-wrap -->

<!-- NOTIF POPUP -->
<?php if($show_notif): ?>
<div class="notif-overlay show" id="notifPopup">
  <div class="notif-modal">
    <div class="notif-header">
      <div style="font-size:16px;font-weight:800">🔔 Ringkasan Hari Ini</div>
      <button class="notif-close" onclick="document.getElementById('notifPopup').classList.remove('show')">×</button>
    </div>
    <div class="notif-body">
      <div style="font-size:13px;font-weight:800;color:var(--td);margin-bottom:12px">Kehadiran — <?=date('d M Y')?></div>
      <div class="notif-abs-grid">
        <div class="notif-abs-card"><div style="font-size:11px;font-weight:700;color:var(--ts)">Present</div><div class="notif-abs-num" style="color:#15803D"><?=$today_abs['hadir']??0?></div></div>
        <div class="notif-abs-card"><div style="font-size:11px;font-weight:700;color:var(--ts)">Sick</div><div class="notif-abs-num" style="color:#B85050"><?=$today_abs['sakit']??0?></div></div>
        <div class="notif-abs-card"><div style="font-size:11px;font-weight:700;color:var(--ts)">Permission</div><div class="notif-abs-num" style="color:#3A5FA8"><?=$today_abs['izin']??0?></div></div>
        <div class="notif-abs-card"><div style="font-size:11px;font-weight:700;color:var(--ts)">Alpha</div><div class="notif-abs-num" style="color:#6E42A8"><?=$today_abs['alpha']??0?></div></div>
      </div>
      <div style="font-size:13px;font-weight:800;color:var(--td);margin:20px 0 10px">Tugas Pending</div>
      <?php if($tasks_res&&mysqli_num_rows($tasks_res)>0): while($t=mysqli_fetch_assoc($tasks_res)): ?>
        <div class="task-item">
          <div style="display:flex;justify-content:space-between;margin-bottom:4px">
            <span style="font-size:13px;font-weight:700"><?=$t['task_name']?></span>
            <span style="font-size:11px;font-weight:700;color:var(--mm);background:#FDF0F0;padding:2px 8px;border-radius:12px"><?=date('d M Y',strtotime($t['deadline_date']))?></span>
          </div>
          <div style="font-size:12px;color:var(--ts)">→ <?=$t['emp_name']?></div>
        </div>
      <?php endwhile; else: ?>
        <div style="text-align:center;padding:16px;background:var(--cm);border-radius:12px;font-size:13px;color:var(--ts)">Tidak ada tugas pending.</div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php endif; ?>


<script src="dashboard_charts.js"></script>

<script>
const absData  = <?=json_encode($abs_rows)?>;
const projData = <?=json_encode($proj_rows)?>;
const expData  = <?=json_encode($exp_rows)?>;
const deptData = <?=json_encode($dept_rows)?>;
initCharts(absData, projData, expData, deptData);

function setRange(m, btn) {
  document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  // Future: fetch updated chart data for range m
}
</script>
<?php include 'deadpool.php'; ?>
</body>
</html>