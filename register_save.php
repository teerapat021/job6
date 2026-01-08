<?php
include_once 'connect.php'; 

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$fullname = $_POST['fullname'] ?? '';
$email = $_POST['email'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

if ($password != $confirm_password) {
    echo "<script>alert('รหัสผ่านไม่ตรงกัน'); window.history.back();</script>";
    exit();
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO members (username, `password`, fullname, email)
        VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($connect, $sql);

// ✅ เช็ค prepare ก่อน (สำคัญมาก)
if (!$stmt) {
    die("Prepare failed: " . mysqli_error($connect));
}

mysqli_stmt_bind_param(
    $stmt,
    "ssss",
    $username,
    $hashed_password,
    $fullname,
    $email
);

if (mysqli_stmt_execute($stmt)) {
    echo "<script>alert('สมัครสมาชิกสำเร็จ!'); window.location='login.php';</script>";
} else {
    echo "<script>alert('เกิดข้อผิดพลาด'); window.history.back();</script>";
}

mysqli_stmt_close($stmt);
mysqli_close($connect);
?>
