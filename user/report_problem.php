<?php
session_start();
include "../database/config.php";

// เข้าหน้านี้ได้เฉพาะผู้ล็อกอิน
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_msg = "";
$error_msg = "";
$file_errors = [];


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $type     = trim($_POST['problem_type'] ?? "");
    $mood     = trim($_POST['problem_mood'] ?? "");
    $date     = trim($_POST['problem_date'] ?? "");      
    $location = trim($_POST['problem_location'] ?? "");
    $detail   = trim($_POST['problem_detail'] ?? "");

    // ตรวจสอบค่าว่างเบื้องต้น
    if ($type === "" || $mood === "" || $date === "" || $location === "" || $detail === "") {
        $error_msg = "กรุณากรอกข้อมูลให้ครบถ้วน";
    } else {
        // 1) บันทึกลงตาราง report
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO report 
            (problem_type, problem_mood, problem_location, problem_detail, problem_date, user_id, status_id)
             VALUES (?, ?, ?, ?, ?, ?, 1)"
        );
        mysqli_stmt_bind_param($stmt, "sssssi", $type, $mood, $location, $detail, $date, $user_id);
        $ok_report = mysqli_stmt_execute($stmt);

        if ($ok_report) {
            $problem_id = mysqli_insert_id($conn);

            // 2) จัดการอัปโหลดรูปหลายไฟล์ (ไม่บังคับมีรูป)
            if (isset($_FILES['images']) && is_array($_FILES['images']['name'])) {
                $allowed_mime = ['image/jpeg', 'image/png'];
                $allowed_ext  = ['jpg', 'jpeg', 'png'];
                $max_bytes    = 2 * 1024 * 1024; // 2MB
                $upload_dir = __DIR__ . "/../upload/reports/";

                // วนบันทึกรูป
                $count = count($_FILES['images']['name']);
                $stmt_file = mysqli_prepare(
                    $conn,
                    "INSERT INTO file_report (problem_id, file_name, file_path, uploaded_date) VALUES (?, ?, ?, ?)"
                );
                $today = date("Y-m-d");

                // เตรียม finfo สำหรับเช็ค mime
                $finfo = new finfo(FILEINFO_MIME_TYPE);

                for ($i = 0; $i < $count; $i++) {
                    
                    if ($_FILES['images']['error'][$i] === UPLOAD_ERR_NO_FILE) {
                        continue; // ไม่ได้เลือกไฟล์ในช่องนี้
                    }

                    $tmp_name = $_FILES['images']['tmp_name'][$i];
                    $orig_name = $_FILES['images']['name'][$i];
                    $size = $_FILES['images']['size'][$i];

                    // เช็คขนาด
                    if ($size > $max_bytes) {
                        $file_errors[] = "$orig_name: ไฟล์ใหญ่เกิน 2MB";
                        continue;
                    }

                    // เช็ค mime และนามสกุล
                    $mime = $finfo->file($tmp_name) ?: '';
                    $ext = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));
                    if (!in_array($mime, $allowed_mime, true) || !in_array($ext, $allowed_ext, true)) {
                        $file_errors[] = "$orig_name: อนุญาตเฉพาะ JPG, JPEG, PNG";
                        continue;
                    }

                    // ตั้งชื่อไฟล์ใหม่กันชนกัน: probid_timestamp_rand.ext
                    $new_name = "rep{$problem_id}_" . time() . "_" . bin2hex(random_bytes(3)) . "." . $ext;
                    $dest_path_fs = $upload_dir . $new_name;                       // path บนดิสก์
                    $dest_path_db = "upload/reports/" . $new_name;                // path เก็บลง DB

                    // ย้ายไฟล์
                    if (!@move_uploaded_file($tmp_name, $dest_path_fs)) {
                        $file_errors[] = "$orig_name: อัปโหลดไม่สำเร็จ";
                        continue;
                    }

                    // บันทึกข้อมูลไฟล์ลงตาราง file_report
                    mysqli_stmt_bind_param($stmt_file, "isss", $problem_id, $new_name, $dest_path_db, $today);
                    mysqli_stmt_execute($stmt_file);
                }
                mysqli_stmt_close($stmt_file);
            }

            mysqli_stmt_close($stmt);

            
            $success_msg = "ส่งรายงานเรียบร้อยแล้ว ✅ กำลังกลับไปหน้าหลัก...";
            header("Refresh: 2; url=home.php");
        } else {
            $error_msg = "เกิดข้อผิดพลาดในการบันทึกข้อมูล ❌";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายงานปัญหา - MeTime</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #e8f2ff; 
            font-family: 'Prompt', sans-serif; 
            padding-bottom: 100px;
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
            text-align: center; 
            font-size: 20px; 
        }
        .card-wrap {
            max-width: 520px; 
            margin: 18px auto; 
        }
        .card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 8px 20px rgba(0,0,0,.08);
        }
        .form-label { font-weight: 600; }
        .mood-group { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
        .mood-btn {
            border: 2px solid #cfe3ff;
            background: #fff;
            border-radius: 14px;
            padding: 10px 6px;
            text-align: center;
            cursor: pointer;
            user-select: none;
        }
        .mood-btn span.emoji { font-size: 24px; display: block; }
        .mood-btn.active {
            border-color: #084B83;
            box-shadow: 0 0 0 3px rgba(8,75,131,.12);
        }
        .btn-submit {
            background-color: #084B83; 
            color: #fff; 
            border-radius: 25px; 
            padding: 10px 0; 
            width: 100%;
        }
        .btn-submit:hover { background-color: #06355e; }
        .help { font-size: 12px; color: #6c757d; }
    </style>
</head>
<body>

<div class="header">รายงานปัญหา</div>

<div class="card-wrap">
    <div class="card p-3 p-md-4">
        <?php if ($success_msg): ?>
            <div class="alert alert-success text-center mb-3"><?= htmlspecialchars($success_msg); ?></div>
        <?php endif; ?>
        <?php if ($error_msg): ?>
            <div class="alert alert-danger text-center mb-3"><?= htmlspecialchars($error_msg); ?></div>
        <?php endif; ?>
        <?php if (!empty($file_errors)): ?>
            <div class="alert alert-warning">
                <div class="fw-bold mb-1">อัปโหลดไฟล์บางรายการไม่สำเร็จ:</div>
                <ul class="mb-0">
                    <?php foreach ($file_errors as $fe): ?>
                        <li><?= htmlspecialchars($fe); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" novalidate>
            <!-- ประเภทปัญหา -->
            <div class="mb-3">
                <label class="form-label">คุณไปเจอปัญหาแบบไหนมา</label>
                <select name="problem_type" class="form-select" required>
                    <option value="">-- เลือกประเภทปัญหา --</option>
                    <option value="ความเครียดจากการเรียน">ความเครียดจากการเรียน</option>
                    <option value="ความกดดันส่วนตัว">ความกดดันส่วนตัว</option>
                    <option value="ปัญหาความสัมพันธ์">ปัญหาความสัมพันธ์</option>
                    <option value="ปัญหาครอบครัว">ปัญหาครอบครัว</option>
                    <option value="สุขภาพจิต">สุขภาพจิต</option>
                    <option value="อื่นๆ">อื่นๆ</option>
                </select>
            </div>

            <!-- อารมณ์-->
            <div class="mb-3">
                <label class="form-label d-block">ตอนนี้คุณเป็นอย่างไรกับปัญหาที่พบ</label>
                <input type="hidden" name="problem_mood" id="mood_value" required>
                <div class="mood-group">
                    <div class="mood-btn" data-mood="ดีมาก">
                        <span class="emoji">😊</span>
                        <small>ชิวๆ</small>
                    </div>
                    <div class="mood-btn" data-mood="เฉยๆ">
                        <span class="emoji">😐</span>
                        <small>พอไหวอยู่</small>
                    </div>
                    <div class="mood-btn" data-mood="ไม่ค่อยโอเค">
                        <span class="emoji">😔</span>
                        <small>ไม่สบายใจ</small>
                    </div>
                    <div class="mood-btn" data-mood="แย่มาก">
                        <span class="emoji">😢</span>
                        <small>แย่มากๆ</small>
                    </div>
                </div>
                <div class="help mt-1">แตะเพื่อเลือก 1 อารมณ์</div>
            </div>

            <!-- วันที่เกิดเหตุ -->
            <div class="mb-3">
                <label class="form-label">คุณเจอปัญหาวันไหน</label>
                <input type="date" name="problem_date" class="form-control" required>
            </div>

            <!-- สถานที่ -->
            <div class="mb-3">
                <label class="form-label">แจ้งสถานที่ให้เราทราบ (ถ้ามี)</label>
                <input type="text" name="problem_location" class="form-control" placeholder="เช่น ในวิทยาลัย / บ้าน / ออนไลน์" required>
            </div>

            <!-- รายละเอียด -->
            <div class="mb-3">
                <label class="form-label">เล่ารายละเอียดให้เราฟังหน่อย</label>
                <textarea name="problem_detail" class="form-control" rows="4" placeholder="เขียนรายละเอียดที่ต้องการรายงาน..." required></textarea>
            </div>

            <!-- แนบรูปหลายไฟล์ -->
            <div class="mb-3">
                <label class="form-label">ถ้าคุณรูปภาพ/วิดีโอหลักฐานโปรดแนปให้เราทราบด้วย (ถ้ามี)</label>
                <input type="file" name="images[]" class="form-control" accept=".jpg,.jpeg,.png" multiple>
                <div class="help mt-1">อนุญาตเฉพาะ JPG, JPEG, PNG • ไม่เกิน 2MB ต่อไฟล์</div>
            </div>

            <button type="submit" class="btn btn-submit">ส่งรายงาน</button>
        </form>
    </div>
</div>

<?php include "../includes/bottombar.php"; ?>

<script>
// จัดการปุ่มอารมณ์: ทำ active และเซ็ตค่า hidden input
document.querySelectorAll('.mood-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.mood-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('mood_value').value = btn.getAttribute('data-mood');
    });
});
</script>

</body>
</html>
