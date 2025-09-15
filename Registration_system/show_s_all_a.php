<?php
session_start();
if (!isset($_SESSION['sid'])) {
    header("Location: loginR.php");
    exit();
}

include 'condb.php';
$daname = "registration_system";
if($conn -> select_db($daname)){
}
else{
    echo "Error selecting database:".$conn ->error;
}

$sql = "SELECT student.*, teacher.name AS tname FROM student LEFT JOIN teacher ON student.tid = teacher.tid";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายชื่อนักเรียนทั้งหมด</title>
    
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #e3f2fd, #ffffff);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            margin-top: 60px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #0d6efd;
            text-align: center;
            margin-bottom: 30px;
        }

        .table th, .table td {
            vertical-align: middle;
        }

        .back-link {
            margin-top: 20px;
            text-align: center;
        }

        .back-link a {
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>รายชื่อนักเรียนทั้งหมด</h2>
    <form action="edit_student_form.php" method="post">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-primary">
                    <tr>
                        <th>รหัสนักเรียน</th>
                        <th>ชื่อ</th>
                        <th>คณะ</th>
                        <th>สาขา</th>
                        <th>ชั้นปี</th>
                        <th>อายุ</th>
                        <th>ที่อยู่</th>
                        <th>อีเมล</th>
                        <th>เบอร์โทร</th>
                        <th>อาจารย์ที่ปรึกษา</th>
                        <th>แก้ไข</th>
                        <th>ลบ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while($row = $result->fetch_assoc()){
                        echo "<tr>";
                        echo "<td>".$row['sid']."</td>";
                        echo "<td>".$row['name']."</td>";
                        echo "<td>".$row['faculty']."</td>";
                        echo "<td>".$row['major']."</td>";
                        echo "<td>".$row['year']."</td>";
                        echo "<td>".$row['age']."</td>";
                        echo "<td>".$row['address']."</td>";
                        echo "<td>".$row['email']."</td>";
                        echo "<td>".$row['tel']."</td>";
                        echo "<td>".$row['tname']."</td>";
                        echo "<td><a class='btn btn-sm btn-warning' href='edit_student_form.php?sid=".$row['sid']."&name=".$row['name']."&faculty=".$row['faculty']."&major=".$row['major']."&year=".$row['year']."&tid=".$row['tid']."&password=".$row['password']."&age=".$row['age']."&address=".$row['address']."&email=".$row['email']."&tel=".$row['tel']."'>แก้ไข</a></td>";
                        echo "<td><a class='btn btn-sm btn-warning' href='deletestudent.php?sid=".$row["sid"]."'>ลบ</a></td> ";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <div class="back-link">
            <a href="page-admin.php" class="btn btn-outline-primary">← ย้อนกลับ</a>
        </div>
    </form>
</div>

<!-- Bootstrap JS (optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
