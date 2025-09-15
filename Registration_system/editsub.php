<?php
include "condb.php";
$dbname = "registration_system";
if($conn -> select_db($dbname)){
   
}
else{
    echo "Error selecting database:".$conn ->error;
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


$subname = $_REQUEST['subname'];
$sec = $_REQUEST['sec'];
$credits = $_REQUEST['credits'];
$tid = $_REQUEST['tid'];
$subid = $_REQUEST['subid'];
$before = $_REQUEST['before'];

//เช็คก่อนเพิ่มว่ามีรหัสวิชานี้ในระบบแล้วหรือยัง
$sql_check = "SELECT * FROM subject WHERE subid = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("i", $subid);
$stmt_check->execute();
$result = $stmt_check->get_result();
if ($result->num_rows > 0) {
    echo "<center>❌ มีรหัสวิชานี้ในระบบแล้ว</center>";
    echo "<a href='editsubform.php?subid=" . $subid. "&subname=" . $subname. "&sec=" . $sec. "&credits=" . $credits. "&tid=" . $tid. "'>[Back]</a>";
    exit();
   
}
$sql = "UPDATE subject SET subid='$subid',subname='$subname', sec='$sec', credits='$credits', tid='$tid' WHERE subid='$before'";
if($conn->query($sql)===TRUE){
    echo "<center> แก้ในระบบแล้ว</center>";
     //include "show_sub_a.php";
    echo "<a href='show_sub_t.php'>[Back]</a>";
}
else{
    echo "Error updating record: ".$conn->error;
}
?>
</div>
</body>
</html>
