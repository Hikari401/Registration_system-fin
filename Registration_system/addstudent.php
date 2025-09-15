<?php
include 'condb.php';
$dbname = "registration_system";
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มนักเรียน</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background: linear-gradient(to right, #e0eafc, #cfdef3);
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 100px auto;
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .success {
            color: #2e7d32;
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .error {
            color: #d32f2f;
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        a {
            text-decoration: none;
            color: #4a90e2;
            font-weight: 500;
            font-size: 18px;
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            border: 2px solid #4a90e2;
            border-radius: 6px;
            transition: background 0.3s, color 0.3s;
        }

        a:hover {
            background: #4a90e2;
            color: white;
        }
    </style>
</head>
<body>
<div class="container">
<?php
if ($conn -> select_db($dbname)) {
    
} else {
    echo "<div class='error'>เกิดข้อผิดพลาดในการเลือกฐานข้อมูล: " . $conn->error . "</div>";
    exit();
}

if (isset($_POST['sid'])) {
    $sid = $_POST['sid'];
    $password = $_POST['password'];
    $name = $_POST['name'];
    $faculty = $_POST['faculty'];
    $major = $_POST['major'];
    $year = $_POST['year'];
    $age = $_POST['age'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $tel = $_POST['tel'];
    $tid = $_POST['tid'];
}

// ตรวจสอบซ้ำว่ามีอยู่หรือยัง
$sql_check = "SELECT * FROM student WHERE sid = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("s", $sid);
$stmt_check->execute();
$result = $stmt_check->get_result();
if ($result->num_rows > 0) {
    echo "<div class='error'>❌ มีนักเรียนนี้ในระบบแล้ว</div>";
    echo "<a href='addstudentform.php'>ย้อนกลับ</a>";
    exit();
}

// เพิ่มข้อมูล
$sql = "INSERT INTO student (sid, password, name, faculty, major, year, age, address, email, tel, tid) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssiisssi", $sid, $password, $name, $faculty, $major, $year, $age, $address, $email, $tel, $tid);
if ($stmt->execute()) {
    echo "<div class='success'>✅ เพิ่มนักเรียนเรียบร้อยแล้ว</div>";
    echo "<a href='page-admin.php'>กลับหน้าหลัก</a>";
} else {
    echo "<div class='error'>❌ เพิ่มนักเรียนไม่สำเร็จ: " . $conn->error . "</div>";
    echo "<a href='addstudentform.php'>ย้อนกลับ</a>";
}
?>
</div>
</body>
</html>
