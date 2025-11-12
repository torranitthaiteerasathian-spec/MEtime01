<?php
session_start(); // ต้องมีบรรทัดนี้เพื่อใช้งาน SESSION
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>เข้าสู่ระบบ - MeTime</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #79A8D8;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      font-family: 'Prompt', sans-serif;
      margin: 0;
    }
    .login-box {
      width: 100%;
      max-width: 350px;
      text-align: center;
    }
    .logo {
      width: 140px;
      margin-bottom: 20px;
      opacity: 0.9;
    }
    .form-control {
      border-radius: 25px;
      padding: 10px 15px;
      border: none;
      box-shadow: 0 2px 4px rgba(0,0,0,0.15);
    }
    .btn-login {
      background-color: #084B83;
      color: #fff;
      border-radius: 25px;
      padding: 10px 0;
      width: 100%;
      font-size: 16px;
    }
    .btn-login:hover {
      background-color: #06355e;
    }
  </style>
</head>
<body>

  <div class="login-box">
    <!-- โลโก้ -->
    <img src="assets/images/Modern_Wordmark_Logo_for__MEtime_-removebg-preview.png" alt="MeTime Logo" class="logo">

    <!-- แสดง Error ถ้ามี -->
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger text-center py-2">
            <?= $_SESSION['error']; ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- ฟอร์มล็อกอิน -->
    <form method="POST" action="check_login.php">
      <div class="mb-3">
        <input type="text" name="student_id" class="form-control" placeholder="รหัสนักศึกษา" required>
      </div>
      <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="รหัสผ่าน" required>
      </div>
      <button type="submit" class="btn btn-login mt-2">เข้าสู่ระบบ</button>
    </form>
  </div>

</body>
</html>
