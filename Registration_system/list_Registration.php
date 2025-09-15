<?php
session_start();
include "condb.php";

if (!isset($_SESSION['tid'])) {
    echo "No teacher is logged in.";
    exit();
}

if (!isset($_GET['subid'])) {
    echo "ไม่พบรหัสวิชา";
    exit();
}

$subid = $_GET['subid'];

$dbname = "registration_system";
if (!$conn->select_db($dbname)) {
    echo "Error selecting database: " . $conn->error;
    exit();
}

$sql = "SELECT 
            registration.subid,
            subject.subname,
            subject.sec,
            subject.credits,
            registration.sid,
            student.name AS sname,
            registration.semester,
            registration.year
        FROM registration
        INNER JOIN subject ON registration.subid = subject.subid
        INNER JOIN student ON registration.sid = student.sid
        WHERE subject.subid = ?
        ORDER BY student.sid";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $subid);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<h2 style='text-align:center;'>ผลการลงทะเบียนของนักเรียน</h2>";
    echo "<table border='1' cellpadding='10' cellspacing='0' style='margin:auto; border-collapse: collapse; background: #fff;'>
            <thead style='background-color:#007acc; color:white;'>
                <tr>
                    <th>รหัสวิชา</th>
                    <th>ชื่อวิชา</th>
                    <th>หน่วยกิต</th>
                    <th>กลุ่มเรียน</th>
                    <th>รหัสนักศึกษา</th>
                    <th>ชื่อนักศึกษา</th>
                    <th>ภาคการศึกษา</th>
                    <th>ปีการศึกษา</th>
                    <th>ถอน</th>
                </tr>
            </thead>
            <tbody>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['subid']}</td>
                <td>{$row['subname']}</td>
                <td>{$row['credits']}</td>
                <td>{$row['sec']}</td>
                <td>{$row['sid']}</td>
                <td>{$row['sname']}</td>
                <td>{$row['semester']}</td>
                <td>{$row['year']}</td>
                <td><a href='list_Registration_delete.php?subid={$row['subid']}&sid={$row['sid']}')'>ลบ</a></td>
              </tr>";
    }

    echo "</tbody></table>";
    echo "<div style='text-align:center; margin-top:20px;'>
            <a href='show_sub_t.php'>ย้อนกลับ</a>
          </div>";
} else {
    echo "<h2 style='text-align:center;'>ไม่มีนักเรียนลงทะเบียนในรายวิชานี้</h2>";
}
?>
