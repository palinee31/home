<?php
include 'connect_db.php';

// บันทึกเช็คชื่อ
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['student_name']) && isset($_POST['student_id'])) {
    $student_name = $_POST['student_name'];
    $student_id   = $_POST['student_id'];
    $date = date("Y-m-d");
    $time = date("H:i:s");

    $stmt = $conn->prepare("INSERT INTO attendance (student_id, student_name, date, time) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $student_id, $student_name, $date, $time);
    $stmt->execute();
    $stmt->close();
    $msg = "เช็คชื่อเรียบร้อย!";
}

// ค้นหาประวัติ
$records = [];
$search_id = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search_id'])) {
    $search_id = $_POST['search_id'];
    $sql = "SELECT * FROM attendance WHERE student_id = ? ORDER BY date DESC, time DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $search_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $records = $result->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ระบบเช็คชื่อ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h1 class="mb-4 text-center">ระบบเช็คชื่อนักเรียน</h1>

    <!-- เช็คชื่อ -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">เช็คชื่อ</div>
        <div class="card-body">
            <?php if (!empty($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
            <form method="post" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">ชื่อ</label>
                    <input type="text" name="student_name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">รหัสนักเรียน</label>
                    <input type="text" name="student_id" class="form-control" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success">เช็คชื่อ</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ดูประวัติ -->
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white">ดูประวัติการเช็คชื่อ</div>
        <div class="card-body">
            <form method="post" class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">รหัสนักเรียน</label>
                    <input type="text" name="search_id" class="form-control" required value="<?= htmlspecialchars($search_id) ?>">
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">ค้นหา</button>
                </div>
            </form>

            <?php if (!empty($records)): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>รหัสนักเรียน</th>
                            <th>ชื่อ</th>
                            <th>วันที่</th>
                            <th>เวลา</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($records as $row): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['student_id']) ?></td>
                            <td><?= htmlspecialchars($row['student_name']) ?></td>
                            <td><?= $row['date'] ?></td>
                            <td><?= $row['time'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search_id'])): ?>
                <div class="alert alert-danger">ไม่พบข้อมูลของรหัสนี้</div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
