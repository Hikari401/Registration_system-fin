<?php
include "condb.php";
session_start();
if (!isset($_SESSION['sid'])) {
    header("Location: loginR.php");
    exit();
}
$dbname = "registration_system";
$conn->select_db($dbname);

$subid = $_REQUEST['subid'];
$subname = $_REQUEST['subname'];
$sec = $_REQUEST['sec'];
$credits = $_REQUEST['credits'];
$tid = $_REQUEST['tid'];
$before = $subid;

?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขรายวิชา</title>
    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #e0eafc, #cfdef3);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .form-wrapper {
            background: white;
            padding: 35px 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 500px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        form input[type="text"],
        form input[type="number"],
        form input[type="submit"] {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
            transition: border 0.3s;
        }

        form input[type="text"]:focus,
        form input[type="number"]:focus  {
            border-color: #007acc;
            outline: none;
        }

        form input[type="submit"] {
            background-color: #007acc;
            color: white;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        form input[type="submit"]:hover {
            background-color: #005f99;
        }

        .back-link {
            margin-top: 15px;
            text-align: center;
        }

        .back-link a {
            color: #007acc;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="form-wrapper">
    <h2>แก้ไขข้อมูลรายวิชา</h2>
    <form action="editsub_a.php" method="post">
        <?php
        echo "<label for='subid'>รหัสวิชา</label>";
        echo "<input type='number' name='subid' value='$subid'>";
        echo "<input type='hidden' name='before' value='$before'>";

        echo "<label for='subname'>ชื่อวิชา</label>";
        echo "<input type='text' name='subname' value='$subname' placeholder='ชื่อวิชา' required>";

        echo "<label for='sec'>กลุ่มที่</label>";
        echo "<input type='text' name='sec' value='$sec' placeholder='กลุ่มที่' required>";

        echo "<label for='credits'>หน่วยกิต</label>";
        echo "<input type='text' name='credits' value='$credits' placeholder='หน่วยกิต' required>";

        echo "<label for='tid'>รหัสอาจารย์ผู้สอน</label>";
        echo "<input type='text' name='tid' value='$tid' placeholder='รหัสอาจารย์ผู้สอน' required>";

        echo "<input type='submit' value='บันทึกการเปลี่ยนแปลง'>";
        ?>
    </form>

    <div class="back-link">
        <a href="show_sub_a.php">ย้อนกลับ</a>
    </div>
</div>

</body>
</html>
