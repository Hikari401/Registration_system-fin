<?php
session_start();
include "condb.php";

if (!isset($_SESSION['tid'])) {
    echo "No teacher is logged in.";
    exit();
}
$tid = $_SESSION['tid']; // tid ของอาจารย์ที่ล็อกอิน

$dbname = "registration_system";
if ($conn->select_db($dbname)) {
    echo "<div class='status'>Database <strong>$dbname</strong> selected successfully!</div>";
} else {
    echo "<div class='status error'>Error selecting database: " . $conn->error . "</div>";
}

$sql = "SELECT subject.subid, subject.subname, subject.sec, subject.credits, teacher.name 
        FROM subject 
        INNER JOIN teacher ON subject.tid = teacher.tid
        WHERE subject.tid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $tid);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>แสดงรายวิชาที่อาจารย์สอน</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f4f4;
            margin: 40px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .status {
            text-align: center;
            padding: 10px;
            background-color: #e0ffe0;
            color: #006600;
            border: 1px solid #00aa00;
            margin-bottom: 20px;
            width: 50%;
            margin: 10px auto;
            border-radius: 5px;
        }
        .status.error {
            background-color: #ffe0e0;
            color: #cc0000;
            border-color: #cc0000;
        }
        table {
            margin: auto;
            border-collapse: collapse;
            width: 90%;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        table th, table td {
            border: 1px solid #ccc;
            padding: 12px 15px;
            text-align: center;
        }
        table th {
            background-color: #007acc;
            color: white;
        }
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .back-link {
            text-align: center;
            margin-top: 20px;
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

<h2>รายวิชาที่ครูสอน</h2>

<?php
if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
        <th>รหัสวิชา</th>
        <th>ชื่อวิชา</th>
        <th>กลุ่มที่</th>
        <th>หน่วยกิต</th>
        <th>อาจารย์ผู้สอน</th>
        <th>ผู้ลงทะเบียน</th>
        <th>แก้ไขวิชา</th>
        <th>ลบวิชา</th>
    </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["subid"] . "</td>";
        echo "<td>" . $row["subname"] . "</td>";
        echo "<td>" . $row["sec"] . "</td>";
        echo "<td>" . $row["credits"] . "</td>";
        echo "<td>" . $row["name"] . "</td>";
        echo "<td><a href='list_Registration.php?subid=".$row["subid"]."'>[ดูผู้ลงทะเบียน]</a></td> ";
        echo "<td><a href='editsubform.php?subid=". $row["subid"]."&subname=" .$row["subname"]."&sec=" . $row["sec"]."&credits=".$row["credits"]."&tid=".$tid."'>[แก้ไข]</a></td>";
        echo "<td><a href='deletesub.php?subid=".$row["subid"]."'>[ลบ]</a></td> ";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<div class='status error'>ไม่มีข้อมูล</div>";
}
?>

<div class="back-link">
    <a href="page-teacher.php">[ ย้อนกลับ ]</a>
</div>

</body>
</html>
