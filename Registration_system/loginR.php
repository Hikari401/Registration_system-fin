<?php
include 'condb.php';
session_start();

if (isset($_POST["login"])) {
    $_SESSION['name'] = $_POST['sid'];
    $_SESSION['sid'] = $_POST['sid'];
    $_SESSION['password'] = $_POST['password'];
    
    echo $_SESSION['sid'];
    echo $_SESSION['password'];
    

    header("Location: c.php");
    exit();
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body {
      height: 100vh;
      margin: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #f4f6f9;
      font-family: "Prompt", sans-serif;
    }

    .login-card {
      background: #fff;
      border: 1px solid #dee2e6;
      border-radius: 10px;
      padding: 40px 35px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 400px;
    }

    .login-card h2 {
      font-weight: 600;
      color: #0d6efd;
      margin-bottom: 25px;
      text-align: center;
    }

    .form-label {
      font-weight: 500;
      color: #333;
    }

    .form-control {
      border-radius: 8px;
      padding: 12px;
    }

    .btn-login {
      background-color: #0d6efd;
      border: none;
      border-radius: 8px;
      padding: 12px;
      font-size: 1rem;
      font-weight: 500;
      width: 100%;
      margin-top: 10px;
    }

    .btn-login:hover {
      background-color: #0b5ed7;
    }

    .register-link {
      display: block;
      margin-top: 15px;
      text-align: center;
      font-size: 0.9rem;
      color: #0d6efd;
      text-decoration: none;
    }

    .register-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <h2>เข้าสู่ระบบ</h2>

    <?php if (isset($_GET['error'])): ?>
      <div class="alert alert-danger" role="alert">
        <?php echo htmlspecialchars($_GET['error']); ?>
      </div>
    <?php endif; ?>

    <form action="loginR.php" method="post">
      <!-- Username field -->
      <div class="mb-3">
        <label for="sid" class="form-label">ชื่อผู้ใช้</label>
        <input type="text" name="sid" class="form-control" placeholder="กรอกชื่อผู้ใช้" required>
      </div>

      <!-- Password field -->
      <div class="mb-3">
        <label for="password" class="form-label">รหัสผ่าน</label>
        <input type="password" name="password" class="form-control" placeholder="กรอกรหัสผ่าน" required>
      </div>

      <!-- Login button -->
      <input type="submit" name="login" class="btn btn-login" value="เข้าสู่ระบบ">
    </form>

    
  </div>
</body>
</html>
