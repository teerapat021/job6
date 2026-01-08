<?php
session_start();

if (!isset($_SESSION['mem_ID'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include 'navbar.php'; ?>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0">
            <i class="bi bi-person-circle"></i> ข้อมูลสมาชิก
          </h5>
        </div>

        <div class="card-body text-center">
          <i class="bi bi-person-circle fs-1 text-primary"></i>

          <h4 class="mt-3">
            <?= htmlspecialchars($_SESSION['fullname']); ?>
          </h4>

          <p class="text-muted mb-2">
            <i class="bi bi-envelope"></i>
            <?= htmlspecialchars($_SESSION['email']); ?>
          </p>

          <hr>

          <a href="logout.php" class="btn btn-danger">
            <i class="bi bi-box-arrow-right"></i> ออกจากระบบ
          </a>
        </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>
