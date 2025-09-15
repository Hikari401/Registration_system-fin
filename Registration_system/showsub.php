<?php
include "condb.php";
$dbname = "registration_system";

if ($conn->select_db($dbname)) {
    // ถ้าเลือกฐานข้อมูลสำเร็จ ไม่ต้องแสดงข้อความใน UI
} else {
    echo "<div class='error'>Error selecting database: " . $conn->error . "</div>";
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
    <title>แสดงรายวิชาทั้งหมด</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #dfe9f3, #ffffff);
            padding: 40px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        table {
            margin: auto;
            border-collapse: collapse;
            width: 90%;
            max-width: 1000px;
            background-color: #ffffff;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 14px 20px;
            text-align: center;
        }

        th {
            background-color: #007acc;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #eef7ff;
        }

        .no-data {
            text-align: center;
            font-size: 18px;
            color: red;
        }

        .back-link {
            text-align: center;
            margin-top: 30px;
        }

        .back-link a {
            text-decoration: none;
            color: #007acc;
            font-weight: bold;
            font-size: 16px;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        .error {
            text-align: center;
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h2>รายวิชาทั้งหมดในระบบ</h2>

<?php
if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>รหัสวิชา</th>
            <th>ชื่อวิชา</th>
            <th>กลุ่มที่</th>
            <th>หน่วยกิต</th>
            <th>อาจารย์ผู้สอน</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row["subid"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["subname"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["sec"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["credits"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<div class='no-data'>ไม่มีข้อมูล</div>";
}
?>

<div class="back-link">
    <a href="page-user.php">[ ย้อนกลับ ]</a>
</div>

</body>
</html>
