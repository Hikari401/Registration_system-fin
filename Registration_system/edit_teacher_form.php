<?php
session_start();
        if (!isset($_SESSION['sid'])) {
            header("Location: loginR.php");
            exit();
        }

        include 'condb.php';
        $conn->select_db('registration_system');

        
        $tid = $_REQUEST['tid'];
        $name = $_REQUEST['name'];
        $faculty = $_REQUEST['faculty'];
        $major = $_REQUEST['major'];
        $password = $_REQUEST['password'];
        $email = $_REQUEST['email'];
        $tel = $_REQUEST['tel'];

        $before = $tid;

       
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Prompt', sans-serif;
        background: linear-gradient(to right, #e0eafc, #cfdef3);
        margin: 0;
        padding: 0;
    }

    form {
        background: #ffffff;
        max-width: 600px;
        margin: 60px auto;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333333;
    }

    input[type="text"],
    select {
        width: 100%;
        padding: 12px;
        margin-bottom: 24px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 16px;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    input[type="text"]:focus,
    select:focus {
        border-color: #4a90e2;
        box-shadow: 0 0 5px rgba(74, 144, 226, 0.5);
        outline: none;
    }

    input[type="submit"] {
        background-color: #4a90e2;
        color: white;
        padding: 14px 24px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }

    input[type="submit"]:hover {
        background-color: #357ab8;
    }

    a {
        display: inline-block;
        margin-top: 20px;
        text-decoration: none;
        color: #4a90e2;
        font-weight: 500;
    }

    a:hover {
        color: #2c5aa0;
    }
</style>

</head>
<body>
    <form action="edit_teacher.php" method="post">
       <?php

        echo "<input type='hidden' name='subid' value='$tid'>";
        echo "<input type='hidden' name='before' value='$before'>";

        echo "<label for='name'>ชื่อ:</label>";
        echo "<input type='text' id='name' name='name' value='$name' required><br>";

        echo "<label for='password'>Password:</label>";
        echo "<input type='text' id='password' name='password' value='$password' required><br>";

        echo "<label for='faculty'>คณะ:</label>";
        echo "<input type='text' id='faculty' name='faculty' value='$faculty' required><br>";

        echo "<label for='major'>สาขา:</label>";
        echo "<input type='text' id='major' name='major' value='$major' required><br>";


        echo "<label for='email'>อีเมล:</label>";
        echo "<input type='text' id='email' name='email' value='$email' required><br>";

        echo "<label for='tel'>เบอร์โทรศัพท์:</label>";
        echo "<input type='text' id='tel' name='tel' value='$tel' required><br>";

            echo "<br>";
        echo "<input type='submit' value='บันทึกการแก้ไข'>";
        ?>
        <a href="show_s_all_a.php">ย้อนกลับ</a>
    </form>
</body>
</html>