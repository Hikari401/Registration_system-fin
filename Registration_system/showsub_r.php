<?php
include "condb.php";
$dbname = "registration_system";

if ($conn->select_db($dbname)) {
    // ตัดข้อความแสดงผลเดิมทิ้งเพื่อไม่ให้รก
} else {
    echo "<div class='error'>Error selecting database: " . $conn->error . "</div>";
    exit();
}

if (isset($_POST['semester'])) {
    $semester = $_POST['semester'];
    $year = $_POST['year'];
} elseif (isset($_GET['semester'])) {
    $semester = $_GET['semester'];
    $year = $_GET['year'];
} else {
    echo "<div class='error'>ไม่พบข้อมูลภาคการศึกษา</div>";
    exit();
}

$sql = "SELECT subject.subid, subject.subname, subject.sec, subject.credits, teacher.name 
        FROM subject 
        INNER JOIN teacher ON subject.tid = teacher.tid";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายวิชาที่เปิดสอน</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(to right, #f1f9ff, #ffffff);
            margin: 0;
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #003366;
        }

        .table-container {
            overflow-x: auto;
            margin-top: 20px;
        }

        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #007acc;
            color: white;
            position: sticky;
            top: 0;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        a.register-btn {
            padding: 6px 12px;
            background-color: #28a745;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        a.register-btn:hover {
            background-color: #218838;
        }

        .error {
            color: #c00;
            text-align: center;
            margin-top: 30px;
        }

        .back-link {
            text-align: center;
            margin-top: 30px;
        }

        .back-link a {
            text-decoration: none;
            color: #007acc;
            font-weight: bold;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h2>รายวิชาที่เปิดสอน ปีการศึกษา <?= htmlspecialchars($year) ?> ภาค <?= htmlspecialchars($semester) ?></h2>

<div class="table-container">
<?php
if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
        <th>รหัสวิชา</th>
        <th>ชื่อวิชา</th>
        <th>กลุ่มที่</th>
        <th>หน่วยกิต</th>
        <th>อาจารย์ผู้สอน</th>
        <th>ลงทะเบียน</th>
    </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["subid"] . "</td>";
        echo "<td>" . $row["subname"] . "</td>";
        echo "<td>" . $row["sec"] . "</td>";
        echo "<td>" . $row["credits"] . "</td>";
        echo "<td>" .$row["name"] . "</td>";
        echo "<td><a class='register-btn' href='r.php?subid=" . $row["subid"] . "&semester=" . $semester . "&year=" . $year . "'>ลงทะเบียน</a></td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<div class='error'>ไม่มีข้อมูลรายวิชา</div>";
}
?>
</div>

<div class="back-link">
    <a href="page-user.php">[ ย้อนกลับ ]</a>
</div>

</body>
</html>
