<?php
session_start();
include "condb.php";

$dbname = "registration_system";
if (!$conn->select_db($dbname)) {
    die("Error selecting database: " . $conn->error);
}

if (!isset($_SESSION['tid'])) {
    echo "No teacher is logged in.";
    exit();
}

$tid = $_SESSION['tid'];

$sql = "SELECT student.sid, student.name, student.faculty, student.major, student.year,student.age,student.address,student.email,student.tel ,teacher.name AS tname
        FROM student
        INNER JOIN teacher ON student.tid = teacher.tid";

$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>นักเรียนในที่ปรึกษา</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #f8f9fa, #e3f2fd);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            margin-top: 60px;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        h2 {
            color: #0d6efd;
            margin-bottom: 30px;
        }
        .back-link {
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center">รายชื่อนักเรียนในที่ปรึกษา</h2>

    <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-primary">
                    <tr>
                        <th>รหัสนักศึกษา</th>
                        <th>ชื่อนักศึกษา</th>
                        <th>คณะ</th>
                        <th>สาขา</th>
                        <th>ชั้นปี</th>
                        <th>อายุ</th>
                        <th>ที่อยู่</th>
                        <th>อีเมล</th>
                        <th>เบอร์โทร</th>
                        <th>อาจารย์ที่ปรึกษา</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row["sid"] ?></td>
                            <td><?= $row["name"] ?></td>
                            <td><?= $row["faculty"] ?></td>
                            <td><?= $row["major"] ?></td>
                            <td><?= $row["year"] ?></td>
                            <td><?= $row["age"] ?></td>
                            <td><?= $row["address"] ?></td>
                            <td><?= $row["email"] ?></td>
                            <td><?= $row["tel"] ?></td>
                            <td><?= $row["tname"] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <div class="text-center back-link">
            <a href="page-admin.php" class="btn btn-outline-primary">← กลับหน้าหลัก</a>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center" role="alert">
            ไม่พบนักเรียนในที่ปรึกษา
        </div>
        <div class="text-center back-link">
            <a href="page-admin.php" class="btn btn-outline-primary">← กลับหน้าหลัก</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
