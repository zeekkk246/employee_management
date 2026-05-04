<?php
$conn = mysqli_connect('localhost', 'root', '', 'employee_management');
if (!$conn) die("Fail");

// Create Tables
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS projects (
    project_id INT AUTO_INCREMENT PRIMARY KEY,
    project_name VARCHAR(255) NOT NULL,
    description TEXT,
    deadline DATE NOT NULL,
    status ENUM('Planning', 'Ongoing', 'Finished', 'Overdue') DEFAULT 'Planning',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS project_assignments (
    assignment_id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    emp_id VARCHAR(4) NOT NULL,
    role_in_project VARCHAR(100),
    FOREIGN KEY (project_id) REFERENCES projects(project_id) ON DELETE CASCADE,
    FOREIGN KEY (emp_id) REFERENCES employee(emp_id) ON DELETE CASCADE
)");

// Insert Sample Projects
$p1 = "EMS System Migration";
$d1 = date('Y-m-d', strtotime('+14 days'));
mysqli_query($conn, "INSERT INTO projects (project_name, description, deadline, status) VALUES ('$p1', 'Migrasi basis data ke server utama Cloud.', '$d1', 'Ongoing')");
$pid1 = mysqli_insert_id($conn);

$p2 = "Marketing Campaign Q2";
$d2 = date('Y-m-d', strtotime('+7 days'));
mysqli_query($conn, "INSERT INTO projects (project_name, description, deadline, status) VALUES ('$p2', 'Persiapan iklan media sosial untuk kuartal kedua.', '$d2', 'Ongoing')");
$pid2 = mysqli_insert_id($conn);

$p3 = "Security Audit 2024";
$d3 = date('Y-m-d', strtotime('-2 days'));
mysqli_query($conn, "INSERT INTO projects (project_name, description, deadline, status) VALUES ('$p3', 'Audit kepatuhan keamanan siber tahunan.', '$d3', 'Overdue')");
$pid3 = mysqli_insert_id($conn);

// Assign Employees (Using IDs like E021, E022, etc.)
mysqli_query($conn, "INSERT INTO project_assignments (project_id, emp_id, role_in_project) VALUES ($pid1, 'E011', 'Project Owner')");
mysqli_query($conn, "INSERT INTO project_assignments (project_id, emp_id, role_in_project) VALUES ($pid1, 'E021', 'Lead Developer')");
mysqli_query($conn, "INSERT INTO project_assignments (project_id, emp_id, role_in_project) VALUES ($pid2, 'E020', 'Campaign Manager')");
mysqli_query($conn, "INSERT INTO project_assignments (project_id, emp_id, role_in_project) VALUES ($pid3, 'E022', 'Lead Auditor')");

echo "Project system initialized.";
?>
