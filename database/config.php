<?php
// ตั้งค่าการเชื่อมต่อฐานข้อมูล
$host = "localhost";        // ชื่อโฮสต์ (ปกติเป็น localhost)
$username = "root";         // Username MySQL (ของ XAMPP ใช้ root)
$password = "";             // Password (ของ XAMPP เว้นว่าง)
$dbname = "metime";         // ชื่อฐานข้อมูลของคุณ

// สร้างการเชื่อมต่อ
$conn = mysqli_connect($host, $username, $password, $dbname);

// ตรวจ
