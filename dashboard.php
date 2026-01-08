<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['position']) || $_SESSION['position'] !== 'admin') {
    header("Location: profile.php");
    exit();
}
?>
<!doctype html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">
  <h4><i class="bi bi-speedometer2"></i> Dashboard</h4>

  <div class="row mt-4">
    <div class="col-md-4">
      <div class="card shadow-sm text-center">
        <div class="card-body">
          <i class="bi bi-people fs-1 text-primary"></i>
          <h5 class="mt-2">Members</h5>
          <a href="member.php" class="btn btn-primary btn-sm">
            จัดการสมาชิก
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
