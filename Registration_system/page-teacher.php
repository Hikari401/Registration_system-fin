<?php
session_start();
if (!isset($_SESSION['name'])) {
    header("Location: loginR.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Teacher Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, rgba(227, 242, 253, 1), #ffffff);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .container {
      margin-top: 8%;
      padding: 40px;
      background: #ffffff;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .btn-xl {
      padding: 15px 30px;
      font-size: 1.2rem;
      margin: 10px;
    }
    .btn-primary {
      background-color: #007bff;
      border: none;
    }
    .btn-primary:hover {
      background-color: #0056b3;
    }
    .btn-danger {
      background-color: #dc3545;
      border: none;
    }
    .btn-danger:hover {
      background-color: #a71d2a;
    }
    h1, h3 {
      color: #333;
    }
    footer {
      text-align: center;
      padding: 20px 0;
      color: #777;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

<div class="container text-center">
  <h1 class="mb-4">ยินดีต้อนรับ, <span class="text-primary"><?= htmlspecialchars($_SESSION['name']) ?></span></h1>
  <h3 class="mb-4"><em>ระบบลงทะเบียนเรียน (Teacher Dashboard)</em></h3>

  <div class="d-grid gap-3 col-6 mx-auto">
    <a href="show_sub_t.php" class="btn btn-primary btn-xl">📚 วิชาที่คุณสอน</a>
    <a href="show_s_t.php" class="btn btn-primary btn-xl">👨‍🎓 นักเรียนที่ปรึกษา</a>
    <a href="addsubform.php" class="btn btn-primary btn-xl">เพิ่มวิชาที่สอน</a>
    <a href="Change_password_form_t.php" class="btn btn-primary btn-xl">เปลี่ยนรหัสผ่าน</a>
  </div>

  <form action="page-user.php" method="post" class="mt-4">
    <input type="submit" name="logout" value="🚪 ออกจากระบบ" class="btn btn-danger btn-xl">
  </form>
</div>

<footer>
  &copy; <?= date("Y") ?> Registration System | All rights reserved.
</footer>

</body>
</html>

<?php
if (isset($_POST["logout"])) {
    session_destroy();
    header("Location: loginR.php");
    exit();
}
?>
