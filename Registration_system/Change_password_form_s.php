<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เปลี่ยนรหัสผ่าน</title>

    <!-- ฟอนต์ไทย -->
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;500;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Prompt', sans-serif;
            background: linear-gradient(to right, #dfe9f3, #ffffff);
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        .container {
            max-width: 420px;
            margin: 100px auto;
            background: #ffffff;
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        label {
            font-weight: 500;
            margin-top: 15px;
            display: block;
            color: #444;
        }

        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input[type="password"]:focus {
            border-color: #4a90e2;
            outline: none;
        }

        input[type="submit"] {
            width: 100%;
            background-color: #4a90e2;
            color: white;
            border: none;
            padding: 14px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 30px;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #357ab8;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #4a90e2;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .back-link:hover {
            color: #2a66a0;
            text-decoration: underline;
        }

        @media (max-width: 500px) {
            .container {
                margin: 40px 20px;
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>

<?php
session_start();
$sid = $_SESSION['sid'] ?? $_REQUEST['sid'] ?? '';
?>

<div class="container">
    <form action="Change_password_s.php" method="post">
        <h2>เปลี่ยนรหัสผ่าน</h2>

        <input type="hidden" name="sid" value="<?= $sid ?>">

        <label for="before">รหัสผ่านเดิม</label>
        <input type="password" name="before" placeholder="รหัสผ่านเดิม" required>

        <label for="password">รหัสผ่านใหม่</label>
        <input type="password" name="password" placeholder="รหัสผ่านใหม่" required>

        <input type="submit" name="submit" value="เปลี่ยนรหัสผ่าน">
    </form>

    <a class="back-link" href="page-user.php">← ย้อนกลับ</a>
</div>

</body>
</html>
