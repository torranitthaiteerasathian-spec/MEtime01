<?php
session_start();

if (isset($_POST['confirm'])) {
    session_unset();
    session_destroy();
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ออกจากระบบ</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background-color: #f8f9fa;
    font-family: 'Prompt', sans-serif;
}
.confirm-box {
    max-width: 380px;
    margin: 120px auto;
    background: #fff;
    padding: 25px;
    border-radius: 14px;
    text-align: center;
    box-shadow: 0 6px 18px rgba(0,0,0,.1);
}
</style>
</head>
<body>

<div class="confirm-box">
    <h4 class="fw-bold text-danger mb-3">ยืนยันการออกจากระบบ</h4>
    <p>คุณต้องการออกจากระบบหรือไม่?</p>

    <form method="POST" class="d-flex justify-content-between mt-3">
        <a href="dashboard.php" class="btn btn-secondary w-50 me-2">ยกเลิก</a>
        <button type="submit" name="confirm" class="btn btn-danger w-50">ออกจากระบบ</button>
    </form>
</div>

</body>
</html>
