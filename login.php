<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Form - Blue Modern</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <style>
    body {
      background: linear-gradient(135deg, #007bff, #00c6ff);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Poppins', sans-serif;
    }

    .login-card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      padding: 2rem;
      width: 100%;
      max-width: 380px;
      animation: fadeIn 0.7s ease-in-out;
    }

    .login-card h3 {
      color: #007bff;
      font-weight: 600;
      text-align: center;
      margin-bottom: 1.5rem;
    }

    .form-control:focus {
      border-color: #00aaff;
      box-shadow: 0 0 0 0.2rem rgba(0,170,255,0.25);
    }

    .btn-login {
      background: linear-gradient(90deg, #007bff, #00bfff);
      border: none;
      color: #fff;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-login:hover {
      background: linear-gradient(90deg, #0069d9, #00a1e0);
      transform: scale(1.03);
    }

    .text-muted a {
      color: #007bff;
      text-decoration: none;
    }

    .text-muted a:hover {
      text-decoration: underline;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
  <div class="login-card">
    <h3>เข้าสู่ระบบ</h3>
    <form action="check_login.php" method="POST">
      <div class="mb-3">
        
        <label for="text" class="form-label">รหัสผู้ใช้</label>
        <input type="text" class="form-control" id="username" name="username">
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">รหัสผ่าน</label>
        <input type="password" class="form-control" id="password" placeholder="••••••••"
        name="password">
      </div>
      <div class="d-grid">
        <button type="submit" class="btn btn-login">เข้าสู่ระบบ</button>
      </div>
    </form>
    <p class="text-center text-muted mt-3">
      ยังไม่มีบัญชี? <a href='register_form.php'>สมัครสมาชิก</a>
    </p>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
