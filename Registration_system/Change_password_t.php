<?php
include 'condb.php';
session_start();

if (!isset($_SESSION['tid'])) {
    header("Location: loginR.php");
    exit();
}

$dbname = "registration_system";
$conn->select_db($dbname);

// รับค่าจากฟอร์ม
$password = $_REQUEST["password"];
$before = $_REQUEST["before"];
$tid = $_POST["tid"] ?? $_SESSION['tid'] ?? '';

// 1. ตรวจสอบรหัสผ่านเดิมว่าตรงหรือไม่
$check_sql = "SELECT * FROM teacher WHERE tid = '$tid' AND password = '$before'";
$result = $conn->query($check_sql);

if ($result->num_rows === 0) {
    echo "<center style='color: red; font-family: Prompt;'>❌ รหัสผ่านเดิมไม่ถูกต้อง</center>";
    echo "<center><a href='Change_password_form_t.php'>[ย้อนกลับ]</a></center>";
    exit();
}

// 2. ถ้าถูกต้อง → ทำการอัปเดตรหัสผ่านใหม่
$update_sql = "UPDATE teacher SET password = '$password' WHERE tid = '$tid'";
$update_result = $conn->query($update_sql);

if ($update_result) {
    echo "<center style='color: green; font-family: Prompt;'>✅ เปลี่ยนรหัสผ่านเรียบร้อยแล้ว</center>";
    echo "<center><a href='page-teacher.php'>[กลับหน้าหลัก]</a></center>";
} else {
    echo "เกิดข้อผิดพลาดในการอัปเดตรหัสผ่าน: " . $conn->error;
}
?>
