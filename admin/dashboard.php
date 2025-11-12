<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php"); exit();
}
require_once "../database/config.php";

// ดึงค่าจำนวนผู้ใช้
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users"))['c'];

// จำนวนรายงานทั้งหมด
$total_reports = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM report"))['c'];

// จำนวนผู้ส่งรายงานจริง
$total_report_users = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(DISTINCT user_id) AS c FROM report
"))['c'];

// สถานะรายงาน
$status = [];
$st = mysqli_query($conn, "
    SELECT status_id, COUNT(*) AS c FROM report GROUP BY status_id
");
while($r = mysqli_fetch_assoc($st)) {
    $status[$r['status_id']] = $r['c'];
}

// mood chart
$moods = [];
$md = mysqli_query($conn, "
    SELECT problem_mood, COUNT(*) AS c FROM report GROUP BY problem_mood
");
while($r = mysqli_fetch_assoc($md)) {
    $moods[$r['problem_mood']] = $r['c'];
}

// รายงานล่าสุด
$latest = mysqli_query($conn,"
    SELECT problem_id, problem_type, problem_mood, problem_date
    FROM report ORDER BY problem_id DESC LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Dashboard - MEtime Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<?php include "sidebar.php"; ?>
<?php include "header.php"; ?>

<div class="container-fluid mt-4">
    <h3 class="fw-bold text-primary mb-3">ภาพรวมระบบ</h3>

    <!-- สรุปว-->

    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card shadow-sm p-3 text-center">
                <h5>ผู้ใช้งานทั้งหมด</h5>
                <h2 class="text-primary"><?= $total_users ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3 text-center">
                <h5>รายงานทั้งหมด</h5>
                <h2 class="text-danger"><?= $total_reports ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3 text-center">
                <h5>ผู้ที่เคยรายงาน</h5>
                <h2 class="text-success"><?= $total_report_users ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3 text-center">
                <h5>อัตรารายงาน / ผู้ใช้</h5>
                <h2 class="text-warning">
                    <?= $total_users > 0 ? round($total_report_users / $total_users * 100) : 0 ?>%
                </h2>
            </div>
        </div>

    </div>

    <!-- กราฟ -->

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card p-3 shadow-sm">
                <h5>สัดส่วนสถานะรายงาน</h5>
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-3 shadow-sm">
                <h5>อารมณ์จากรายงาน</h5>
                <canvas id="moodChart"></canvas>
            </div>
        </div>
    </div>

    <!-- รายงานล่าสุด -->

    <div class="card shadow-sm p-3 mt-4">
        <h5>5 รายงานล่าสุด</h5>
        <table class="table">
            <tr>
                <th>ID</th>
                <th>ประเภท</th>
                <th>อารมณ์</th>
                <th>วันที่</th>
            </tr>
            <?php while($r = mysqli_fetch_assoc($latest)): ?>
            <tr>
                <td><?= $r['problem_id'] ?></td>
                <td><?= htmlspecialchars($r['problem_type']) ?></td>
                <td><?= htmlspecialchars($r['problem_mood']) ?></td>
                <td><?= $r['problem_date'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>

<script>

// Chart status
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: ['ส่งแล้ว', 'รับเรื่องแล้ว', 'กำลังดำเนินการ', 'เสร็จสิ้น', 'ปฏิเสธ'],
        datasets: [{
            data: [
                <?= $status[1] ?? 0 ?>,
                <?= $status[2] ?? 0 ?>,
                <?= $status[3] ?? 0 ?>,
                <?= $status[4] ?? 0 ?>,
                <?= $status[5] ?? 0 ?>
            ]
        }]
    }
});

// Chart mood
new Chart(document.getElementById('moodChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_keys($moods)) ?>,
        datasets: [{
            data: <?= json_encode(array_values($moods)) ?>
        }]
    }
});
</script>

</body>
</html>
