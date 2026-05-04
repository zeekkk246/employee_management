<?php
define('BYPASS_AUTH', true);
require_once 'koneksi.php';

// 1. Get all project IDs
$projects = [];
$res = mysqli_query($conn, "SELECT project_id FROM projects");
while($row = mysqli_fetch_assoc($res)) {
    $projects[] = $row['project_id'];
}

// 2. Get all employee IDs
$employees = [];
$res = mysqli_query($conn, "SELECT emp_id FROM employee");
while($row = mysqli_fetch_assoc($res)) {
    $employees[] = $row['emp_id'];
}

if (empty($projects)) {
    echo "No projects found. Seeding some projects first...\n";
    $p_data = [
        ['PRJ-A101', 'Modern UI Redesign', 'Revamping the hospital dashboard to modern standards.'],
        ['PRJ-B202', 'Mobile App Integration', 'Connecting the EMS system with Flutter mobile app.'],
        ['PRJ-C303', 'Inventory System v2', 'Upgrading the medication inventory tracking.'],
        ['PRJ-D404', 'Patient Portal', 'Building a secure portal for patients to see records.'],
        ['PRJ-E505', 'HR Analytics Dashboard', 'Visualizing employee attendance and performance.']
    ];
    foreach($p_data as $p) {
        $id = $p[0]; $name = $p[1]; $desc = $p[2];
        $deadline = date('Y-m-d', strtotime('+' . rand(30, 90) . ' days'));
        mysqli_query($conn, "INSERT INTO projects (project_id, project_name, description, status, deadline) 
                           VALUES ('$id', '$name', '$desc', 'Ongoing', '$deadline')");
        $projects[] = $id;
    }
}

echo "Seeding assignments for " . count($projects) . " projects...\n";

// 3. Assign 3-7 random employees to each project
foreach ($projects as $prj_id) {
    // Clear old assignments first (just in case)
    mysqli_query($conn, "DELETE FROM project_assignments WHERE project_id = '$prj_id'");
    
    $assigned_ids = (array)array_rand($employees, rand(3, 7));
    
    foreach ($assigned_ids as $idx) {
        $emp_id = $employees[$idx];
        $res = mysqli_query($conn, "INSERT INTO project_assignments (project_id, emp_id) VALUES ('$prj_id', '$emp_id')");
        if ($res) {
            echo "Assigned $emp_id to $prj_id\n";
        } else {
            echo "Error assigning $emp_id: " . mysqli_error($conn) . "\n";
        }
    }
}

echo "Project assignments successfully re-connected!";
?>
