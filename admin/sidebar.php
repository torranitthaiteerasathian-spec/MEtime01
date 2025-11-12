<?php
// ป้องกันการเข้าถึงโดยตรง
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 240px;
            height: 100vh;
            background: #2F5597;
            color: white;
            padding: 20px 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.2);
        }
        .sidebar h2 {
            text-align: center;
            font-size: 20px;
            margin-bottom: 30px;
            font-weight: bold;
            color: #fff;
        }
        .sidebar a {
            display: block;
            padding: 12px 25px;
            color: white;
            font-size: 16px;
            text-decoration: none;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }
        .sidebar a:hover {
            background: rgba(255,255,255,0.15);
        }
        .sidebar .active {
            background: rgba(255,255,255,0.25);
            border-left: 4px solid #00D1FF;
        }
        .sidebar a i {
            margin-right: 10px;
        }
        body {
            margin-left: 240px;
            background-color: #f4f6f9;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>MEtime system</h2>
        <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-gauge"></i> Dashboard
        </a>
        <a href="reports.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-file-lines"></i> จัดการรายงาน
        </a>
        <a href="consult.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'consult.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-comments"></i> จัดการคำปรึกษา
        </a>
        <a href="logout.php">
            <i class="fa-solid fa-right-from-bracket"></i> ออกจากระบบ
        </a>
    </div>
</body>
</html>
