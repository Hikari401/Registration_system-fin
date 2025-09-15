<?php
session_start();

if (!isset($_SESSION['name'])) {
    header("Location: loginR.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ยินดีต้อนรับ</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #e0f7fa, #ffffff);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .welcome-box {
      background: #fff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      text-align: center;
    }
    .welcome-box h1 {
      color: #007acc;
      font-size: 32px;
      margin-bottom: 20px;
    }
    .welcome-box em {
      color: #555;
      font-size: 18px;
    }
    .btn-xl {
      padding: 12px 24px;
      font-size: 16px;
      margin: 8px;
    }
    .logout-btn {
      margin-top: 20px;
    }
  </style>
</head>
<body>

  <div class="welcome-box">
    <h1>ยินดีต้อนรับ, <?= htmlspecialchars($_SESSION['name']) ?>!</h1>
    <p><em>ระบบลงทะเบียนเรียน</em></p>

    <div class="mt-4">
      <a class="btn btn-primary btn-xl" href="t.php">ลงทะเบียน</a>
      <a class="btn btn-success btn-xl" href="showsub.php">รายวิชาที่สามารถลงทะเบียนได้</a>
      <a class="btn btn-info btn-xl text-white" href="Registration_results.php">ผลลงทะเบียน</a>
      <a class="btn btn-info btn-xl text-white" href="Change_password_form_s.php">เปลี่ยนรหัส</a>
    </div>

    <form action="page-user.php" method="post" class="logout-btn">
      <input type="submit" name="logout" value="ออกจากระบบ" class="btn btn-danger btn-xl">
    </form>
  </div>

</body>
</html>

<?php
if (isset($_POST["logout"])) {
    session_destroy();
    header("Location: loginR.php");
    exit();
}
?>
