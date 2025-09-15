<?php
session_start();
include "condb.php";

$dbname = "registration_system";
if (!$conn->select_db($dbname)) {
    echo "Error selecting database: " . $conn->error;
    exit();
}

// Query รวมข้อมูลจาก registration + student + subject
$sql = "SELECT 
            registration.subid,
            subject.subname,
            subject.credits,
            subject.sec,
            registration.sid,
            student.name AS student_name,
            registration.semester,
            registration.year
        FROM registration
        INNER JOIN student ON registration.sid = student.sid
        INNER JOIN subject ON registration.subid = subject.subid
        ORDER BY registration.year DESC, registration.semester DESC, registration.subid";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2 style='text-align:center;'>ข้อมูลการลงทะเบียนทั้งหมด</h2>";
    echo "<table border='1' cellpadding='10' cellspacing='0' style='margin:auto; border-collapse: collapse; background: #fff;'>
            <thead style='background-color:#007acc; color:white;'>
                <tr>
                    <th>รหัสวิชา</th>
                    <th>ชื่อวิชา</th>
                    <th>กลุ่ม</th>
                    <th>หน่วยกิต</th>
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
                <td>{$row['sec']}</td>
                <td>{$row['credits']}</td>
                <td>{$row['sid']}</td>
                <td>{$row['student_name']}</td>
                <td>{$row['semester']}</td>
                <td>{$row['year']}</td>
                <td><a href='list_Registration_delete_a.php?subid={$row['subid']}&sid={$row['sid']}')'>ลบ</a></td>
              </tr>";
    }

    echo "</tbody></table>";
    echo "<div style='text-align:center; margin-top:20px;'>
            <a href='page-admin.php'>ย้อนกลับ</a>
          </div>";
} else {
    echo "<h3 style='text-align:center;'>ไม่มีข้อมูลการลงทะเบียน</h3>";
}
?>
