<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php"); exit();
}
require_once "../database/config.php";

// รับค่าจากฟอร์ม
$problem_id = isset($_POST['problem_id']) ? (int)$_POST['problem_id'] : 0;
$status_id  = isset($_POST['status_id']) ? (int)$_POST['status_id'] : 0;

// ตรวจสอบค่าเบื้องต้น
$valid_status = [1,2,3,4,5];
if ($problem_id <= 0 || !in_array($status_id, $valid_status, true)) {
    header("Location: reports.php?updated=0"); exit();
}

// อัปเดตสถานะ + เวลา
$sql = "UPDATE report SET status_id = ?, updated_at = NOW() WHERE problem_id = ?";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    header("Location: reports.php?updated=0"); exit();
}
mysqli_stmt_bind_param($stmt, "ii", $status_id, $problem_id);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header("Location: reports.php?updated=" . ($ok ? "1" : "0"));
exit();
