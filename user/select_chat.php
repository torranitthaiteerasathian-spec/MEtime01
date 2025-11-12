<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ปรึกษาปัญหา - MeTime</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #e8f2ff;
            font-family: 'Prompt', sans-serif;
            padding-bottom: 90px;
            min-height: 100vh;
            background-image:
                radial-gradient(#d6e9ff 1px, transparent 1px),
                radial-gradient(#d6e9ff 1px, transparent 1px);
            background-position: 0 0, 25px 25px;
            background-size: 50px 50px;
        }
        .header {
            background-color: #79A8D8;
            color: white;
            padding: 15px;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .header a {
            color: white;
            text-decoration: none;
            font-size: 22px;
            padding: 0 10px;
        }
        .card-wrap {
            max-width: 420px;
            margin: 30px auto;
            text-align: center;
        }
        .card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            padding: 25px;
        }
        .title-emoji {
            font-size: 60px;
        }
        .chat-btn {
            display: block;
            width: 100%;
            padding: 15px;
            border-radius: 15px;
            font-size: 16px;
            border: none;
            margin-bottom: 12px;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-ai {
            background-color: #0098FF;
            color: white;
            box-shadow: 0 5px 15px rgba(0,152,255,0.3);
        }
        .btn-ai:hover {
            background-color: #0074c7;
        }
        .btn-human {
            background-color: #DADADA;
            color: #333;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .btn-human:hover {
            background-color: #bfbfbf;
        }
    </style>
</head>
<body>

<!-- ✅ Header -->
<div class="header">
    <a href="home.php">←</a>
    <span>ปรึกษาปัญหา</span>
    <a href="home.php">🏠</a>
</div>

<!-- ✅ Card Content -->
<div class="card-wrap">
    <div class="card">
        <div class="title-emoji">💭</div>
        <h4 class="fw-bold mt-2">คุณไม่ต้องเผชิญปัญหาคนเดียว</h4>
        <p class="text-muted">MeTime พร้อมรับฟังและช่วยเหลือคุณ</p>

        <a href="ai_chat.php">
            <button class="chat-btn btn-ai">✨ แชทกับผู้ช่วยเสมือนจริง (AI)</button>
        </a>

        <a href="humanchat.php">
            <button class="chat-btn btn-human">👩‍🏫 แชทกับผู้ให้คำปรึกษา</button>
        </a>
    </div>
</div>

<!-- ✅ Bottom Menu -->
<?php include "../includes/bottombar.php"; ?>

</body>
</html>
