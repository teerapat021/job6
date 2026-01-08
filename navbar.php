<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">
      <i class="bi bi-speedometer2"></i> Admin
    </a>

    <div class="collapse navbar-collapse">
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
      <a href="http://localhost/021/logout.php" class="btn btn-outline-light btn-sm">
    <i class="bi bi-box-arrow-right"></i> Logout
</a>

    </div>
  </div>
</nav>
