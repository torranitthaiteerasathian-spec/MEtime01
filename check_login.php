<?php
session_start();
include "database/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM users WHERE student_id = '$student_id' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        // เช็ครหัสผ่านธรรมดา (ไม่เข้ารหัส)
        if ($password === $row['password']) {

            // เก็บข้อมูล session
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['fullname'] = $row['fullname'];
            $_SESSION['role'] = $row['role'];

            // แยกสิทธิ์ผู้ใช้
            if ($row['role'] == 'admin') {
                header("Location: admin/dashboard.php");
                exit();
            } else {
                header("Location: user/mood_check.php");
                exit();
            }

        } else {
            $_SESSION['error'] = "รหัสผ่านไม่ถูกต้อง";
            header("Location: login.php");
            exit();
        }

    } else {
        $_SESSION['error'] = "ไม่พบบัญชีผู้ใช้";
        header("Location: login.php");
        exit();
    }
}
?>
