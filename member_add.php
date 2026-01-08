<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['position']) || $_SESSION['position'] !== 'admin') {
    header("Location: profile.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $fullname = $_POST['fullname'];
    $email    = $_POST['email'];
    $position = $_POST['position'];

    $stmt = mysqli_prepare($connect,
        "INSERT INTO members (username, password, fullname, email, position)
         VALUES (?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "sssss",
        $username, $password, $fullname, $email, $position
    );
    mysqli_stmt_execute($stmt);

    header("Location: member.php");
    exit();
}
?>

<div class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">

      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0">
            <i class="bi bi-person-plus-fill"></i> เพิ่มสมาชิกใหม่
          </h5>
        </div>

        <div class="card-body">
          <form method="post">

            <div class="mb-3">
              <label class="form-label">
                <i class="bi bi-person"></i> Username
              </label>
              <input type="text" class="form-control" name="username" required>
            </div>

            <div class="mb-3">
              <label class="form-label">
                <i class="bi bi-lock"></i> Password
              </label>
              <input type="password" class="form-control" name="password" required>
            </div>

            <div class="mb-3">
              <label class="form-label">
                <i class="bi bi-card-text"></i> Fullname
              </label>
              <input type="text" class="form-control" name="fullname">
            </div>

            <div class="mb-3">
              <label class="form-label">
                <i class="bi bi-envelope"></i> Email
              </label>
              <input type="email" class="form-control" name="email">
            </div>

            <div class="mb-4">
              <label class="form-label">
                <i class="bi bi-shield-lock"></i> Position
              </label>
              <select class="form-select" name="position">
                <option value="user">User</option>
                <option value="admin">Admin</option>
              </select>
            </div>

            <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-success">
                <i class="bi bi-save"></i> บันทึกข้อมูล
              </button>

              <a href="member.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> กลับหน้าสมาชิก
              </a>
            </div>

          </form>
        </div>
      </div>

    </div>
  </div>
</div>
