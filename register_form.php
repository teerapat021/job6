<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ฟอร์มลงทะเบียน (Bootstrap)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">

  <div class="card shadow p-4" style="width: 400px;">
    <h4 class="mb-4 text-center">ฟอร์มลงทะเบียน</h4>

    <form id="registerForm" method="POST" action="register_save.php" novalidate>
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" id="username" name="username" placeholder="ชื่อผู้ใช้" required>
        <div class="form-text">ใช้ตัวอักษรหรือตัวเลข ไม่มีเว้นวรรค</div>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" required>
      </div>

      <div class="mb-3">
        <label for="fullname" class="form-label">Full Name</label>
        <input type="text" class="form-control" id="fullname" name="fullname" placeholder="ชื่อ-นามสกุล" required>
      </div>

      <div class="mb-3 position-relative">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
          <input type="password" class="form-control" id="password" name="password" placeholder="รหัสผ่าน" required minlength="8">
          <button type="button" class="btn btn-outline-secondary" id="togglePw1">แสดง</button>
        </div>
        <div class="form-text">แนะนำใช้ตัวอักษร ตัวเลข และอักขระพิเศษ</div>
      </div>

      <div class="mb-3 position-relative">
        <label for="confirm_password" class="form-label">Confirm Password</label>
        <div class="input-group">
          <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="ยืนยันรหัสผ่าน" required>
          <button type="button" class="btn btn-outline-secondary" id="togglePw2">แสดง</button>
        </div>
        <div class="invalid-feedback" id="pwError">รหัสผ่านไม่ตรงกัน</div>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-primary">สมัครสมาชิก</button>
      </div>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const form = document.getElementById('registerForm');
    const pw = document.getElementById('password');
    const pw2 = document.getElementById('confirm_password');
    const err = document.getElementById('pwError');

    function checkPasswords() {
      if (pw.value && pw2.value && pw.value !== pw2.value) {
        pw2.classList.add('is-invalid');
        err.style.display = 'block';
      } else {
        pw2.classList.remove('is-invalid');
        err.style.display = 'none';
      }
    }

    pw.addEventListener('input', checkPasswords);
    pw2.addEventListener('input', checkPasswords);

    form.addEventListener('submit', (e) => {
      checkPasswords();
      if (!form.checkValidity() || pw.value !== pw2.value) {
        e.preventDefault();
        e.stopPropagation();
        form.classList.add('was-validated');
      }
    });

    function togglePw(inputId, btnId) {
      const input = document.getElementById(inputId);
      const btn = document.getElementById(btnId);
      btn.addEventListener('click', () => {
        if (input.type === 'password') {
          input.type = 'text';
          btn.textContent = 'ซ่อน';
        } else {
          input.type = 'password';
          btn.textContent = 'แสดง';
        }
      });
    }
    togglePw('password', 'togglePw1');
    togglePw('confirm_password', 'togglePw2');
  </script>
</body>
</html>
