<?php
session_start();
include_once 'connect.php';

/* ===== เช็คสิทธิ์ admin ===== */
if (!isset($_SESSION['position']) || $_SESSION['position'] !== 'admin') {
    header("Location: profile.php");
    exit();
}

/* ===== ดึงข้อมูลสมาชิก ===== */
$result = mysqli_query(
    $connect,
    "SELECT mem_ID, username, fullname, email, position FROM members ORDER BY mem_ID DESC"
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Member Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">
      <i class="bi bi-people"></i> จัดการสมาชิก
    </h4>
    <a href="member_add.php" class="btn btn-success">
      <i class="bi bi-person-plus"></i> เพิ่มสมาชิก
    </a>
  </div>

  <div class="card shadow-sm">
    <div class="card-body p-0">
      <table class="table table-striped table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th width="60">ID</th>
            <th>Username</th>
            <th>Fullname</th>
            <th>Email</th>
            <th width="100">Position</th>
            <th width="140" class="text-center">จัดการ</th>
          </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= $row['mem_ID']; ?></td>
            <td><?= htmlspecialchars($row['username']); ?></td>
            <td><?= htmlspecialchars($row['fullname']); ?></td>
            <td><?= htmlspecialchars($row['email']); ?></td>
            <td>
              <span class="badge <?= $row['position'] === 'admin' ? 'bg-danger' : 'bg-secondary'; ?>">
                <?= htmlspecialchars($row['position']); ?>
              </span>
            </td>
            <td class="text-center">
              <a href="member_edit.php?id=<?= $row['mem_ID']; ?>" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil-square"></i>
              </a>
              <a href="member_delete.php?id=<?= $row['mem_ID']; ?>"
                 onclick="return confirm('ยืนยันการลบสมาชิก?')"
                 class="btn btn-danger btn-sm">
                <i class="bi bi-trash"></i>
              </a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

</body>
</html>
