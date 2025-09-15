<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มรายวิชา</title>

    <!-- ✅ Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #e3f2fd, #ffffff);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 500px;
            margin: 80px auto;
            background: #ffffff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #0d6efd;
            margin-bottom: 30px;
        }

        label {
            margin-top: 15px;
            font-weight: 500;
            color: #333;
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            font-size: 16px;
            margin-top: 8px;
            transition: 0.3s;
        }

        input[type="text"]:focus, 
        input[type="number"]:focus,
        select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 8px rgba(13, 110, 253, 0.2);
            outline: none;
        }

        input[type="submit"] {
            width: 100%;
            background-color: #0d6efd;
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            border-radius: 6px;
            margin-top: 25px;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #0b5ed7;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #0d6efd;
            font-weight: 500;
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
        <form action="addsub_a.php" method="post">
            <label for="subid">รหัสวิชา</label>
            <input type="number" name="subid" placeholder="รหัสวิชา" required>

            <label for="subname">ชื่อวิชา</label>
            <input type="text" name="subname" placeholder="ชื่อวิชา" required>

            <label for="sec">กลุ่มที่</label>
            <input type="text" name="sec" placeholder="กลุ่มที่" required>

             <label for="credits">หน่วยกิต</label>
            <input type="text" name="credits" placeholder="หน่วยกิต" required>


            <label for="tid">อาจารย์ผู้สอน</label>
            <select name="tid" id="tid" required>
                <option value="" disabled selected>เลือกอาจารย์ที่สอน</option>
                <?php
                include 'condb.php';
                $dbname = 'registration_system';
                if($conn -> select_db($dbname)){
                    echo "Database ".$dbname." selected successfully!<br>";
                }
                else{
                    echo "Error selecting database:".$conn ->error;
                }
                    $teacher_sql = "SELECT * FROM teacher WHERE name != 'admin'";
                    $teacher_result = $conn->query($teacher_sql);
                    while ($teacher = $teacher_result->fetch_assoc()) {
                    echo "<option value='{$teacher['tid']}'>{$teacher['name']}</option>";
        }
        ?>
            </select>
            <input type="submit" name="submit" value="ตกลง">
        </form>
        <a class="back-link" href="page-admin.php">ย้อนกลับ</a>
    </div>
</body>
</html>
