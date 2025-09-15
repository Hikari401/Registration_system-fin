<?php
session_start();
if (!isset($_SESSION['sid'])) {
    header("Location: loginR.php");
    exit();
}

$sid = $_SESSION['sid'];

include "condb.php";
$dbname = "registration_system";
if($conn -> select_db($dbname)){
}
else{
    echo "Error selecting database:".$conn ->error;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ผลการลงทะเบียน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
            padding: 30px;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }
        table {
            background: white;
        }
        th {
            background-color: #3498db;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        a.btn-danger {
            font-size: 0.9em;
        }
        .table-container {
            max-width: 900px;
            margin: 0 auto;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="table-container">
<?php
$sql = "SELECT registration.subid, subject.subname, subject.sec, subject.credits,subject.sec, teacher.name AS tname, 
registration.semester, registration.year FROM registration
JOIN subject ON registration.subid = subject.subid
JOIN teacher ON subject.tid = teacher.tid
WHERE registration.subid = subject.subid AND registration.sid = '$sid'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    echo "<h2>ผลการลงทะเบียน</h2>";
    echo "<table class='table table-bordered table-hover text-center'>
            <thead>
            <tr>
                <th>รหัสวิชา</th>
                <th>ชื่อวิชา</th>
                <th>ตอนเรียน</th>
                <th>หน่วยกิต</th>
                <th>ชื่ออาจารย์ผู้สอน</th>
                <th>ภาคการศึกษา</th>
                <th>ปีการศึกษา</th>
                <th>ถอนรายวิชา</th>
            </tr>
            </thead>
            <tbody>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['subid']."</td>
                <td>".$row['subname']."</td>
                <td>".$row['sec']."</td>
                <td>".$row['credits']."</td>
                <td>".$row['tname']."</td>
                <td>".$row['semester']."</td>
                <td>".$row['year']."</td>
                <td><a href='Registration_results_delete.php?subid=".$row["subid"]."' class='btn btn-danger btn-sm'>ลบ</a></td>
              </tr>";
    }
    echo "</tbody></table>";
    echo "<div class='back-link'><a href='page-user.php' class='btn btn-secondary'>&larr; ย้อนกลับ</a></div>";
} else {
    echo "<h2>ไม่มีผลการลงทะเบียน</h2>";
}
?>
</div>
</body>
</html>
