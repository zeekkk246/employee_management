<?php
$conn = mysqli_connect('localhost', 'root', '', 'employee_management');
if (!$conn) die("Fail");

// Add More Random Projects
$projects = [
    ['Mobile App Redesign', 'Pembaruan UI/UX aplikasi mobile untuk nasabah.', '+30 days', 'Ongoing'],
    ['AI Data Analytics', 'Implementasi model ML untuk prediksi trend penjualan.', '+45 days', 'Planning'],
    ['Infrastructure Upgrade', 'Upgrade server rack dan pemasangan fiber optic baru.', '+5 days', 'Ongoing'],
    ['Employee Wellness Program', 'Program kesehatan mental dan fisik terpadu bagi staff.', '+20 days', 'Ongoing'],
    ['Cyber Security ISO Audit', 'Audit eksternal untuk sertifikasi ISO 27001.', '+60 days', 'Planning'],
    ['Website SEO Optimization', 'Optimasi kata kunci untuk meningkatkan traffic 50%.', '-10 days', 'Overdue'],
    ['New Branch Setup - Bandung', 'Persiapan infrastruktur IT cabang baru Bandung.', '+15 days', 'Ongoing']
];

foreach ($projects as $pj) {
    $name = $pj[0]; $desc = $pj[1]; 
    $deadline = date('Y-m-d', strtotime($pj[2]));
    $status = $pj[3];
    mysqli_query($conn, "INSERT INTO projects (project_name, description, deadline, status) VALUES ('$name', '$desc', '$deadline', '$status')");
}

// Get All Employees
$res = mysqli_query($conn, "SELECT emp_id FROM employee");
$emps = [];
while($row = mysqli_fetch_assoc($res)) { $emps[] = $row['emp_id']; }

// Get All Projects
$res_p = mysqli_query($conn, "SELECT project_id FROM projects");
$pids = [];
while($row = mysqli_fetch_assoc($res_p)) { $pids[] = $row['project_id']; }

// Shuffle and pick ~50% of employees
shuffle($emps);
$target_count = ceil(count($emps) * 0.5);
$selected_emps = array_slice($emps, 0, $target_count);

$roles = ['Developer', 'Designer', 'Analyst', 'Tester', 'Coordinator', 'Support', 'Marketing Spec'];

// Assign selected employees to random projects
foreach ($selected_emps as $idx => $eid) {
    // Pick 1-2 random projects for each selected person
    $num_proj = rand(1, 2);
    $shuffled_pids = $pids;
    shuffle($shuffled_pids);
    $my_pids = array_slice($shuffled_pids, 0, $num_proj);
    
    foreach ($my_pids as $pid) {
        $role = $roles[array_rand($roles)];
        // Check if already assigned
        $check = mysqli_query($conn, "SELECT 1 FROM project_assignments WHERE project_id = $pid AND emp_id = '$eid'");
        if (mysqli_num_rows($check) == 0) {
            mysqli_query($conn, "INSERT INTO project_assignments (project_id, emp_id, role_in_project) VALUES ($pid, '$eid', '$role')");
        }
    }
}

echo "Assigned " . count($selected_emps) . " employees to various projects.";
?>
