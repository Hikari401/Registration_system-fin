<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
        input[type="email"],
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
        input[type="email"]:focus,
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
    <form action="addteacher.php" method="post">
        <h2>เพิ่มครู</h2>
            <label for="name">ชื่อครู</label>
            <input type="text" name="name" placeholder="ชื่อครู" required>

            <label for="password">รหัสผ่าน</label>
            <input type="text" name="password" placeholder="รหัสผ่าน  " required>

            <label for="faculty">คณะ</label>
            <input type="text" name="faculty" placeholder="คณะ" required>

            <label for="major">สาขา</label>
            <input type="text" name="major" placeholder="สาขา" required>

            <label for="email">อีเมล</label>
            <input type="email" name="email" placeholder="อีเมล" required>

            <label for="tel">เบอร์โทร</label>
            <input type="text" name="tel" placeholder="เบอร์โทร" required>
            
            <input type="submit" name="submit" value="ตกลง">
        </form>
        <a class="back-link" href="page-admin.php">ย้อนกลับ</a>
    </div>
</body>
</html>