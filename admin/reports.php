<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
require_once "../database/config.php";

// รับตัวกรอง
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$filter = isset($_GET['status']) ? trim($_GET['status']) : 'all';

// สร้างเงื่อนไข WHERE แบบยืดหยุ่น
$where = [];
$params = [];
$types = '';

if ($filter !== 'all' && in_array($filter, ['1', '2', '3', '4', '5'], true)) {
    $where[] = "r.status_id = ?";
    $params[] = (int) $filter;
    $types .= 'i';
}

if ($search !== '') {
    $where[] = "(r.problem_type LIKE ? OR r.problem_mood LIKE ? OR r.problem_location LIKE ?
                 OR r.problem_detail LIKE ? OR r.problem_date LIKE ?
                 OR u.fullname LIKE ? OR u.student_id LIKE ?)";
    for ($i = 0; $i < 7; $i++) {
        $params[] = "%$search%";
        $types .= 's';
    }
}

$where_sql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

// ดึงข้อมูล รายงานล่าสุดอยู่บนสุด
$sql = "SELECT 
            r.problem_id, r.problem_type, r.problem_mood, r.problem_location, r.problem_date, r.problem_detail,
            r.status_id, s.status_name, r.updated_at,
            u.fullname, u.student_id
        FROM report r
        LEFT JOIN report_status s ON r.status_id = s.status_id
        LEFT JOIN users u ON r.user_id = u.user_id
        $where_sql
        ORDER BY r.problem_id DESC";

$stmt = mysqli_prepare($conn, $sql);
if ($params) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// แผนที่สี badge สำหรับสถานะ
function statusBadge($sid)
{
    switch ((int) $sid) {
        case 1:
            return 'secondary'; // ส่งแล้ว
        case 2:
            return 'warning';   // รับเรื่องแล้ว
        case 3:
            return 'info';      // กำลังดำเนินการ
        case 4:
            return 'success';   // เสร็จสิ้น
        case 5:
            return 'danger';    // ปฏิเสธ
        default:
            return 'secondary';
    }
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>จัดการรายงาน - MEtime system (Admin)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <?php include "sidebar.php"; ?>
    <?php include "header.php"; ?>

    <div class="container-fluid mt-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h3 class="fw-bold text-primary mb-0">จัดการรายงานปัญหา</h3>
        </div>

        <!-- ฟอร์มค้นหา + ฟิลเตอร์ -->
        <form class="row g-2 mb-3" method="get">
            <div class="col-md-6">
                <input type="text" class="form-control" name="q"
                    placeholder="ค้นหา (หมวด, อารมณ์, สถานที่, รายละเอียด, วันที่, ชื่อ, รหัส นศ.)"
                    value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="all" <?= $filter === 'all' ? 'selected' : ''; ?>>สถานะ: แสดงทั้งหมด</option>
                    <option value="1" <?= $filter === '1' ? 'selected' : ''; ?>>ส่งแล้ว</option>
                    <option value="2" <?= $filter === '2' ? 'selected' : ''; ?>>รับเรื่องแล้ว</option>
                    <option value="3" <?= $filter === '3' ? 'selected' : ''; ?>>กำลังดำเนินการ</option>
                    <option value="4" <?= $filter === '4' ? 'selected' : ''; ?>>เสร็จสิ้น</option>
                    <option value="5" <?= $filter === '5' ? 'selected' : ''; ?>>ปฏิเสธ</option>
                </select>
            </div>
            <div class="col-md-3 d-grid">
                <button class="btn btn-primary">ค้นหา / กรอง</button>
            </div>
        </form>

        <!-- แจ้งสถานะอัปเดต (ถ้ามี) -->
        <?php if (isset($_GET['updated']) && $_GET['updated'] === '1'): ?>
            <div class="alert alert-success py-2">อัปเดตสถานะเรียบร้อยแล้ว ✅</div>
        <?php elseif (isset($_GET['updated']) && $_GET['updated'] === '0'): ?>
            <div class="alert alert-danger py-2">อัปเดตสถานะไม่สำเร็จ ❌</div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>หมวดปัญหา</th>
                        <th>อารมณ์</th>
                        <th>ผู้ส่ง</th>
                        <th>วันที่ส่ง</th>
                        <th>รายละเอียด</th>
                        <th>สถานะ</th>
                        <th>อัปเดตล่าสุด</th>
                        <th class="text-end">จัดการ</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($result && mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= (int) $row['problem_id'] ?></td>
                                <td><?= htmlspecialchars($row['problem_type']) ?></td>
                                <td><?= htmlspecialchars($row['problem_mood']) ?></td>
                                <td>
                                    <?= htmlspecialchars($row['fullname']) ?>
                                    <div class="text-muted small"><?= htmlspecialchars($row['student_id']) ?></div>
                                </td>
                                <td><?= htmlspecialchars($row['problem_date']) ?></td>
                                <td>
                                    <?php
                                    $short = mb_strimwidth(strip_tags($row['problem_detail']), 0, 40, "...", "UTF-8");
                                    echo htmlspecialchars($short);
                                    ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?= statusBadge($row['status_id']) ?>">
                                        <?= htmlspecialchars($row['status_name'] ?? 'ไม่ทราบ') ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($row['updated_at'])): ?>
                                        <span class="text-muted small"><?= htmlspecialchars($row['updated_at']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted small">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <!-- เปลี่ยนสถานะ -->
                                    <form action="update_status.php" method="post" class="d-inline-flex gap-2">
                                        <input type="hidden" name="problem_id" value="<?= (int) $row['problem_id'] ?>">
                                        <select name="status_id" class="form-select form-select-sm" required>
                                            <option value="1" <?= $row['status_id'] == 1 ? 'selected' : ''; ?>>ปัญหาถูกส่งมาแล้ว
                                            </option>
                                            <option value="2" <?= $row['status_id'] == 2 ? 'selected' : ''; ?>>รับเรื่องแล้ว</option>
                                            <option value="3" <?= $row['status_id'] == 3 ? 'selected' : ''; ?>>กำลังดำเนินการ</option>
                                            <option value="4" <?= $row['status_id'] == 4 ? 'selected' : ''; ?>>เสร็จสิ้น</option>
                                            <option value="5" <?= $row['status_id'] == 5 ? 'selected' : ''; ?>>ปฏิเสธ</option>
                                        </select>
                                        <button class="btn btn-sm btn-primary" type="submit">อัปเดต</button>
                                    </form>

                                    <!-- รายละเอียด -->
                                    <!-- ปุ่มเปิด Modal -->
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal"
                                        data-bs-target="#detailModal<?= $row['problem_id'] ?>">
                                        รายละเอียด
                                    </button>

                                    <!-- Modal แสดงรายละเอียด -->
                                    <div class="modal fade" id="detailModal<?= $row['problem_id'] ?>" tabindex="-1"
                                        aria-labelledby="detailLabel<?= $row['problem_id'] ?>" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header bg-primary text-white">
                                                    <h5 class="modal-title" id="detailLabel<?= $row['problem_id'] ?>">
                                                        รายละเอียดรายงาน #<?= $row['problem_id'] ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <dl class="row mb-0">
                                                        <dt class="col-sm-3">หมวดปัญหา:</dt>
                                                        <dd class="col-sm-9"><?= htmlspecialchars($row['problem_type']) ?></dd>

                                                        <dt class="col-sm-3">อารมณ์:</dt>
                                                        <dd class="col-sm-9"><?= htmlspecialchars($row['problem_mood']) ?></dd>

                                                        <dt class="col-sm-3">สถานที่:</dt>
                                                        <dd class="col-sm-9"><?= htmlspecialchars($row['problem_location']) ?>
                                                        </dd>

                                                        <dt class="col-sm-3">วันที่ส่ง:</dt>
                                                        <dd class="col-sm-9"><?= htmlspecialchars($row['problem_date']) ?></dd>

                                                        <dt class="col-sm-3">ผู้ส่ง:</dt>
                                                        <dd class="col-sm-9">
                                                            <?= htmlspecialchars($row['fullname']) ?>
                                                            <small class="text-muted d-block">รหัสนักศึกษา:
                                                                <?= htmlspecialchars($row['student_id']) ?></small>
                                                        </dd>

                                                        <dt class="col-sm-3">รายละเอียด:</dt>
                                                        <dd class="col-sm-9">
                                                            <?= nl2br(htmlspecialchars($row['problem_detail'])) ?></dd>

                                                        <dt class="col-sm-3">สถานะ:</dt>
                                                        <dd class="col-sm-9">
                                                            <span class="badge bg-<?= statusBadge($row['status_id']) ?>">
                                                                <?= htmlspecialchars($row['status_name'] ?? 'ไม่ทราบ') ?>
                                                            </span>
                                                        </dd>

                                                        <dt class="col-sm-3">อัปเดตล่าสุด:</dt>
                                                        <dd class="col-sm-9"><?= htmlspecialchars($row['updated_at'] ?? '—') ?>
                                                        </dd>
                                                    </dl>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">ปิด</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">ไม่พบบันทึกรายงาน</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>


        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>