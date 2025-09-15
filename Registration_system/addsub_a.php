<?php
include 'condb.php';
session_start();
if (!isset($_SESSION['sid'])) {
    header("Location: loginR.php");
    exit();
}
$dbname = "registration_system";
if($conn -> select_db($dbname)){
    
}
else{
    echo "Error selecting database:".$conn ->error;
}
if(isset($_POST['subname'])){
$subid =$_POST['subid'];
$subname = $_POST['subname'];
$sec = $_POST['sec'];
$credits = $_POST['credits'];
$tid = $_POST['tid'];

}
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

//เช็คก่อนเพิ่มว่ามีรายวิชานี้ในระบบแล้วหรือยัง
$sql_check = "SELECT * FROM subject WHERE subid = ? ";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("i", $subid);
$stmt_check->execute();
$result = $stmt_check->get_result();
if ($result->num_rows > 0) {
    echo "<center>❌ มีรายวิชานี้ในระบบแล้ว</center>";
    echo "<center><a href='addsubform_a.php'>[Back]</a></center>";
    exit();
}

// ถ้ายังไม่มีรายวิชา ให้ทำการเพิ่มรายวิชา
$sql = "INSERT INTO subject (subid,subname, sec, credits, tid) VALUES (?,?,?,?,?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("issis", $subid,$subname, $sec, $credits, $tid);
if ($stmt->execute()) {
    echo "<center>✅ เพิ่มรายวิชาเรียบร้อยแล้ว</center>";
    echo "<center><a href='page-admin.php'>[Back]</a></center>";
}
else {
    echo "<center>❌ เพิ่มรายวิชาไม่สำเร็จ</center>";
    echo "<center><a href='addsubform_a.php'>[Back]</a></center>";
}
?>
</div>
</body>
</html>
