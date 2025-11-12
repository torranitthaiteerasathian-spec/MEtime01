<?php
session_start();
include "../database/config.php";

// ป้องกันเข้าหน้านี้โดยไม่เข้าสู่ระบบ
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ดึงข้อมูลรายงานของผู้ใช้
$query = "SELECT report.problem_id, report.problem_date, report_status.status_name, report.status_id 
          FROM report 
          LEFT JOIN report_status ON report.status_id = report_status.status_id
          WHERE report.user_id = '$user_id'
          ORDER BY report.problem_id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>หน้าหลัก - MeTime</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f9ff; font-family: 'Prompt', sans-serif; padding-bottom: 80px; }
        .header { background-color: #79A8D8; color: white; padding: 15px; text-align: center; font-size: 20px; }
        .container { text-align: center; }
        .report-box { 
            background: white; 
            border-radius: 10px; 
            padding: 15px; 
            margin: 10px auto; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            max-width: 500px;
            text-align: left;
        }
        .status { font-weight: bold; }
    </style>
</head>
<body>

<div class="header">หน้าหลัก</div>

<div class="container mt-3">

    <h5 class="mb-3 fw-bold">สถานะการรายงานของคุณ</h5>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="report-box">
                <strong>📌 รายงานหมายเลข #<?= $row['problem_id']; ?></strong><br>
                <small>วันที่ส่ง: <?= $row['problem_date']; ?></small><br>
                <span class="status">สถานะ: <?= $row['status_name']; ?></span>

                <?php
                // Progress bar ตามสถานะ
                $progress = 0;
                $color = "secondary";
                if ($row['status_id'] == 1) { $progress = 20; $color = "secondary"; }
                if ($row['status_id'] == 2) { $progress = 40; $color = "warning"; }
                if ($row['status_id'] == 3) { $progress = 70; $color = "info"; }
                if ($row['status_id'] == 4) { $progress = 100; $color = "success"; }
                if ($row['status_id'] == 5) { $progress = 100; $color = "danger"; }
                ?>

                <div class="progress mt-2">
                    <div class="progress-bar bg-<?= $color; ?>" style="width: <?= $progress; ?>%"></div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="text-muted">ยังไม่มีการรายงานปัญหา</p>
    <?php endif; ?>

</div>

<!-- ✅ รวมเมนูล่าง -->
<?php include "../includes/bottombar.php"; ?>

</body>
</html>
