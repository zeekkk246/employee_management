<?php
$conn = mysqli_connect('localhost', 'root', '', 'employee_management');
if (!$conn) die("Fail");

$h = date('Y-m-d');
$data = [
    ['E036', 'Alan Budikusuma', 'Male', 1, 26],
    ['E037', 'Ricky Subagja', 'Male', 1, 27],
    ['E038', 'Hariyanto Arbi', 'Male', 1, 27],
    ['E039', 'Taufik Hidayat', 'Male', 1, 25]
];

foreach ($data as $e) {
    mysqli_query($conn, "INSERT INTO employee (emp_id, emp_name, gender, hire_date, dept_id, position_id) 
                        VALUES ('$e[0]', '$e[1]', '$e[2]', '$h', $e[3], $e[4])");
}

echo "Dept 1 populated.";
?>
