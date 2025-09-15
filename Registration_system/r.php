<?php
session_start();
if (!isset($_SESSION['sid'])) {
    header("Location: loginR.php");
    exit();
}


include "condb.php";
$dbname = "registration_system";
if($conn -> select_db($dbname)){
   
}
else{
    echo "Error selecting database:".$conn ->error;
}

if (!isset($_REQUEST['subid'])) {
    echo "<center>ไม่มีรหัสวิชา</center>";
    header("Location: showsub_r.php");
    exit();
    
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
$subid = $_REQUEST['subid'];
$semester = $_REQUEST['semester'];
$year = $_REQUEST['year'];

//เช็คก่อนว่าเคยลงทะเบียนหรือยัง
$sql_check = "SELECT * FROM registration WHERE sid = ? AND subid = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("si", $_SESSION['sid'], $subid);
$stmt_check->execute();
$result = $stmt_check->get_result();

if ($result->num_rows > 0) {
    echo "<form action='showsub_r.php' method='get'>";
    echo "<input type='hidden' name='semester' value='$semester'>";
    echo "<input type='hidden' name='year' value='$year'>";
    echo "<center>❌ คุณได้ลงทะเบียนวิชานี้แล้ว</center>";
    echo "<center><input type='submit' value='[Back]'></center>";
    echo "</form>";
    exit();
}

// ถ้ายังไม่เคยลงทะเบียน ให้ทำการลงทะเบียน
$sql = "INSERT INTO registration (sid, subid,semester,year) VALUES (?,?,?,?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("siss", $_SESSION['sid'], $subid,$semester,$year);
if ($stmt->execute()) {
    echo "<form action='showsub_r.php' method='get'>";
    echo "<input type='hidden' name='semester' value='$semester'>";
    echo "<input type='hidden' name='year' value='$year'>";
    echo "<center>✅ ลงทะเบียนเรียบร้อยแล้ว</center>";
    echo "<center><input type='submit' value='[Back]'></center>";
    echo "</form>";
}
else {
    echo "<form action='showsub_r.php' method='get'>";
    echo "<input type='hidden' name='semester' value='$semester'>";
    echo "<input type='hidden' name='year' value='$year'>";
    echo "<center>เกิดข้อผิดพลาดในการลงทะเบียน: " . $conn->error . "</center>";
    echo "<center><input type='submit' value='[Back]'></center>";
    echo "</form>";
}
?>
</div>
</body>
</html>