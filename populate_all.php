<?php
$conn = mysqli_connect('localhost', 'root', '', 'employee_management');
if (!$conn) die("Fail");

$h = date('Y-m-d');
$data = [
    ['E021', 'Kevin Sanjaya', 'Male', 8, 5],
    ['E022', 'Marcus Gidieon', 'Male', 9, 12],
    ['E023', 'Greysia Polii', 'Female', 10, 11],
    ['E024', 'Anthony Ginting', 'Male', 11, 14],
    ['E025', 'Jonatan Christie', 'Male', 12, 13],
    ['E026', 'Fajar Alfian', 'Male', 13, 20],
    ['E027', 'Rian Ardianto', 'Male', 14, 17],
    ['E028', 'Apriyani Rahayu', 'Female', 15, 16],
    ['E029', 'Tantowi Ahmad', 'Male', 16, 15],
    ['E030', 'Liliyana Natsir', 'Female', 17, 18],
    ['E031', 'Hendra Setiawan', 'Male', 18, 12],
    ['E032', 'Mohammad Ahsan', 'Male', 19, 19],
    ['E033', 'Praveen Jordan', 'Male', 20, 21],
    ['E034', 'Melati Daeva', 'Female', 21, 22],
    ['E035', 'Susi Susanti', 'Female', 22, 23]
];

foreach ($data as $e) {
    mysqli_query($conn, "INSERT INTO employee (emp_id, emp_name, gender, hire_date, dept_id, position_id) 
                        VALUES ('$e[0]', '$e[1]', '$e[2]', '$h', $e[3], $e[4])");
}

echo "All departments populated.";
?>
