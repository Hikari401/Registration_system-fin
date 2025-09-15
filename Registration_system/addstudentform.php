<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มนักเรียน</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 550px;
            margin: 80px auto;
            background: #ffffff;
            padding: 40px 50px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 35px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #444;
        }

        input[type="text"],
        input[type="password"],
        select {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        input[type="text"]:focus,
        input[type="password"]:focus,
        select:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 8px rgba(0,123,255,0.2);
        }

        input[type="submit"] {
            width: 100%;
            background-color: #007bff;
            color: white;
            border: none;
            padding: 14px;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #007bff;
            text-decoration: none;
            font-weight: 500;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>เพิ่มนักเรียน</h2>
        <form action="addstudent.php" method="post">
            <label for="sid">รหัสนักเรียน</label>
            <input type="text" name="sid" id="sid" placeholder="รหัสนักเรียน" required>

            <label for="password">รหัสผ่าน (Password)</label>
            <input type="password" name="password" id="password" placeholder="รหัสผ่าน" required>

            <label for="name">ชื่อนักเรียน</label>
            <input type="text" name="name" id="name" placeholder="ชื่อนักเรียน" required>

            <label for="faculty">คณะ</label>
            <input type="text" name="faculty" id="faculty" placeholder="คณะ" required>

            <label for="major">สาขา</label>
            <input type="text" name="major" id="major" placeholder="สาขา" required>

            <label for="year">ชั้นปี</label>
            <input type="text" name="year" id="year" placeholder="ชั้นปี" required>

            <label for="age">อายุ</label>
            <input type="text" name="age" id="age" placeholder="อายุ" required>

            <label for="address">ที่อยู่</label>
            <input type="text" name="address" id="address" placeholder="ที่อยู่" required>

            <label for="email">อีเมล</label>
            <input type="text" name="email" id="email" placeholder="อีเมล" required>

            <label for="tel">เบอร์โทรศัพท์</label>
            <input type="text" name="tel" id="tel" placeholder="เบอร์โทรศัพท์" required>

            <label for="tid">อาจารย์ที่ปรึกษา</label>
            <select name="tid" id="tid" required>
                <option value="" disabled selected>เลือกอาจารย์ที่ปรึกษา</option>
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
