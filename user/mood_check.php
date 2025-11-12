<?php
session_start();
include "../database/config.php";

// ป้องกันเข้าหน้านี้โดยไม่ล็อกอิน
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$today = date("Y-m-d");

// ตรวจสอบว่าผู้ใช้เลือกอารมณ์วันนี้แล้วหรือยัง
$checkMood = mysqli_query($conn, "SELECT * FROM user_mood WHERE user_id='$user_id' AND mood_date='$today'");
if (mysqli_num_rows($checkMood) > 0) {
    header("Location: home.php");
    exit();
}

// ถ้ากดส่งอารมณ์
if (isset($_POST['mood'])) {
    $mood = mysqli_real_escape_string($conn, $_POST['mood']);
    mysqli_query($conn, "INSERT INTO user_mood (user_id, mood_check, mood_date) VALUES ('$user_id', '$mood', '$today')");
    header("Location: home.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>วันนี้คุณรู้สึกอย่างไร?</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #79A8D8;
            text-align: center;
            font-family: 'Prompt', sans-serif;
            padding-top: 40px;
            color: white;
        }
        .mood-box {
            background: white;
            border-radius: 15px;
            padding: 15px;
            margin: 10px auto;
            color: black;
            width: 80%;
            max-width: 350px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.2);
        }
        .mood-box:hover {
            background: #f1f1f1;
        }
        .emoji {
            font-size: 35px;
        }
        h2 {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<h2>วันนี้คุณรู้สึกอย่างไร?</h2>
<p>เลือกอารมณ์ของคุณวันนี้</p>

<form method="POST">
    <button name="mood" value="วันนี้ดี๊ดี" class="mood-box">
        <span class="emoji">😊</span> วันนี้ดี๊ดี
    </button>
    <button name="mood" value="ก็เรื่อยๆ นะ เฉยๆ" class="mood-box">
        <span class="emoji">😐</span> ก็เรื่อยๆ นะ เฉยๆ
    </button>
    <button name="mood" value="รู้สึกไม่ค่อยสบายใจ" class="mood-box">
        <span class="emoji">🙂</span> รู้สึกไม่ค่อยสบายใจ
    </button>
    <button name="mood" value="แย่มากๆ" class="mood-box mb-3">
        <span class="emoji">😭</span> แย่มากๆ
    </button>
</form>

</body>
</html>
