<?php
session_start();
include_once 'connect.php';

/* ===== เช็คสิทธิ์แอดมิน ===== */
if (!isset($_SESSION['position']) || $_SESSION['position'] !== 'admin') {
    header("Location: profile.php");
    exit();
}

/* ===== ตรวจสอบ id ===== */
if (!isset($_GET['id'])) {
    header("Location: member.php");
    exit();
}

$id = (int)$_GET['id'];

/* ===== ดึงข้อมูลสมาชิก ===== */
$sql = "SELECT mem_ID, username, fullname, email, position
        FROM members
        WHERE mem_ID = ?";

$stmt = mysqli_prepare($connect, $sql);
if (!$stmt) {
    die("Prepare failed: " . mysqli_error($connect));
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    header("Location: member.php");
    exit();
}

/* ===== อัปเดตข้อมูล ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullname = $_POST['fullname'] ?? '';
    $email    = $_POST['email'] ?? '';
    $position = $_POST['position'] ?? 'user';

    $sql = "UPDATE members
            SET fullname = ?, email = ?, position = ?
            WHERE mem_ID = ?";

    $stmt = mysqli_prepare($connect, $sql);
    if (!$stmt) {
        die("Prepare failed: " . mysqli_error($connect));
    }

    mysqli_stmt_bind_param($stmt, "sssi",
        $fullname, $email, $position, $id
    );

    mysqli_stmt_execute($stmt);

    header("Location: member.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>แก้ไขสมาชิก</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<!-- ===== Navbar ===== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">
      <i class="bi bi-speedometer2"></i> Admin
    </a>

    <ul class="navbar-nav me-auto">
      <li class="nav-item">
        <a class="nav-link" href="dashboard.php">
          <i class="bi bi-house"></i> Home
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="member.php">
          <i class="bi bi-people"></i> Member
        </a>
      </li>
    </ul>

    <span class="navbar-text text-white me-3">
      <i class="bi bi-person-circle"></i> <?= $_SESSION['fullname']; ?>
    </span>

    <a href="logout.php" class="btn btn-outline-light btn-sm">
      <i class="bi bi-box-arrow-right"></i> Logout
    </a>
  </div>
</nav>

<!-- ===== Content ===== -->
<div class="container mt-4">
    <div class="col-md-6 mx-auto">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <i class="bi bi-pencil-square"></i> แก้ไขสมาชิก
            </div>

            <div class="card-body">
                <form method="post">

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input class="form-control"
                               value="<?= htmlspecialchars($data['username']); ?>"
                               disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Fullname</label>
                        <input class="form-control" name="fullname"
                               value="<?= htmlspecialchars($data['fullname']); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email"
                               value="<?= htmlspecialchars($data['email']); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Position</label>
                        <select name="position" class="form-select">
                            <option value="user" <?= $data['position']=='user'?'selected':'' ?>>User</option>
                            <option value="admin" <?= $data['position']=='admin'?'selected':'' ?>>Admin</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="member.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> กลับ
                        </a>
                        <button class="btn btn-warning">
                            <i class="bi bi-save"></i> อัปเดต
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
