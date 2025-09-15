<?php
session_start();
if (!isset($_SESSION['sid'])) {
    header("Location: loginR.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มรายวิชา</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 500px;
            margin: 80px auto;
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 12px 15px;
            margin: 10px 0 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
            transition: 0.3s;
        }

        input[type="text"]:focus,
        input[type="number"]:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 5px rgba(0,123,255,0.2);
        }

        input[type="submit"] {
            width: 100%;
            background-color: #007bff;
            color: white;
            border: none;
            padding: 14px;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>เพิ่มรายวิชา</h2>
        <form action="addsub.php" method="post">
            <label for="subid">รหัสวิชา</label>
            <input type="number" name="subid" placeholder="รหัสวิชา" required>

            <label for="subname">ชื่อวิชา</label>
            <input type="text" name="subname" placeholder="ชื่อวิชา" required>

            <label for="sec">กลุ่มที่</label>
            <input type="text" name="sec" placeholder="กลุ่มที่" required>

            <label for="credits">หน่วยกิต</label>
            <input type="text" name="credits" placeholder="หน่วยกิต" required>

            <label for="tid">รหัสอาจารย์ผู้สอน</label>
            <input type="text" name="tid" value="<?php echo isset($_SESSION['tid']) ? $_SESSION['tid'] : ''; ?>" placeholder="รหัสอาจารย์ผู้สอน" required>

            <input type="submit" name="submit" value="ตกลง">
        </form>
        <a class="back-link" href="page-teacher.php">ย้อนกลับ</a>
    </div>
</body>
</html>
