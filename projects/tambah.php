<?php
require_once '../koneksi.php';

$role = $_SESSION['admin_role'];
if (!is_allowed($role, 'projects/index.php')) {
    header('Location: ../locked.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['project_name']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $deadline = $_POST['deadline'];
    $status = $_POST['status'];
    $assigned_emps = $_POST['emp_ids'] ?? [];

    $sql = "INSERT INTO projects (project_name, description, deadline, status) 
            VALUES ('$name', '$desc', '$deadline', '$status')";
    
    if (mysqli_query($conn, $sql)) {
        $project_id = mysqli_insert_id($conn);
        
        // Add assignments
        foreach ($assigned_emps as $eid) {
            $role_proj = mysqli_real_escape_string($conn, $_POST['role_'.$eid] ?? 'Member');
            mysqli_query($conn, "INSERT INTO project_assignments (project_id, emp_id, role_in_project) 
                                VALUES ($project_id, '$eid', '$role_proj')");
        }
        
        header('Location: index.php');
        exit;
    } else {
        $error = "Gagal menambah project: " . mysqli_error($conn);
    }
}

$employees = mysqli_query($conn, "SELECT emp_id, emp_name FROM employee ORDER BY emp_name ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Add Project — EMS</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --maroon: #7B1D2F; --maroon-dark: #521525; --maroon-mid: #8E233A;
      --cream: #FDF8F3; --cream-dark: #EEDED0; --text-dark: #2B1510;
    }
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Plus Jakarta Sans', sans-serif; }
    body { background-color: var(--cream); color: var(--text-dark); min-height:100vh; padding: 40px; }
    
    .form-container { max-width: 800px; margin: 0 auto; background: white; padding: 40px; border-radius: 24px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); }
    .form-title { font-size: 24px; font-weight: 800; color: var(--maroon-dark); margin-bottom: 30px; }
    
    .form-group { margin-bottom: 20px; }
    label { display: block; font-size: 13px; font-weight: 700; color: #555; margin-bottom: 8px; }
    .form-control { width: 100%; padding: 12px 16px; border-radius: 12px; border: 1.5px solid #EEE; outline: none; transition: 0.3s; }
    .form-control:focus { border-color: var(--maroon); }
    
    .emp-list { max-height: 300px; overflow-y: auto; border: 1.5px solid #EEE; border-radius: 12px; padding: 15px; background: #FAFAFA; }
    .emp-item { display: flex; align-items: center; gap: 15px; padding: 10px; border-bottom: 1px solid #EEE; }
    .emp-item:last-child { border-bottom: none; }
    
    .btn { padding: 12px 30px; border-radius: 12px; font-weight: 800; border: none; cursor: pointer; transition: 0.3s; text-decoration: none; display: inline-block; }
    .btn-primary { background: var(--maroon); color: white; }
    .btn-secondary { background: #EEE; color: #666; }
  </style>
</head>
<body>
  <div class="form-container">
    <div class="form-title">Add Project Baru</div>
    
    <?php if($error): ?>
      <div style="background:#FEE2E2; color:#B91C1C; padding:15px; border-radius:12px; margin-bottom:20px;"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Name Proyek</label>
        <input type="text" name="project_name" class="form-control" placeholder="Contoh: Website Redesign 2024" required>
      </div>
      
      <div class="form-group">
        <label>Description Proyek</label>
        <textarea name="description" class="form-control" style="height:100px;" placeholder="Jelaskan tujuan proyek..."></textarea>
      </div>
      
      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
        <div class="form-group">
          <label>Deadline</label>
          <input type="date" name="deadline" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Status</label>
          <select name="status" class="form-control">
            <option value="Planning">Planning</option>
            <option value="Ongoing">Ongoing</option>
            <option value="Finished">Finished</option>
            <option value="Overdue">Overdue</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label>Pilih Karyawan & Peran</label>
        <div class="emp-list">
          <?php while($e = mysqli_fetch_assoc($employees)): ?>
            <div class="emp-item">
              <input type="checkbox" name="emp_ids[]" value="<?= $e['emp_id'] ?>" id="emp_<?= $e['emp_id'] ?>">
              <label for="emp_<?= $e['emp_id'] ?>" style="margin-bottom:0; flex:1; cursor:pointer;">
                <?= $e['emp_name'] ?> <span style="font-weight:400; color:#999;">(<?= $e['emp_id'] ?>)</span>
              </label>
              <input type="text" name="role_<?= $e['emp_id'] ?>" class="form-control" placeholder="Peran (Lead, Dev, dll)" style="width:200px; padding:6px 12px;">
            </div>
          <?php endwhile; ?>
        </div>
      </div>

      <div style="margin-top:40px; display:flex; gap:15px; justify-content:flex-end;">
        <a href="index.php" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Save Project</button>
      </div>
    </form>
  </div>
</body>
</html>
