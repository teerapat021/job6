<?php
session_start();
include_once 'connect.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    echo "<script>alert('กรุณากรอก Username และรหัสผ่าน'); window.history.back();</script>";
    exit();
}

$sql = "SELECT mem_ID, username, `password`, fullname, email, `position`
        FROM members
        WHERE username = ?";

$stmt = mysqli_prepare($connect, $sql);

// ✅ เช็ค prepare (สำคัญมาก)
if (!$stmt) {
    die("Prepare failed: " . mysqli_error($connect));
}

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if ($row && password_verify($password, $row['password'])) {

    $_SESSION['mem_ID']   = $row['mem_ID'];
    $_SESSION['username'] = $row['username'];
    $_SESSION['fullname'] = $row['fullname'];
    $_SESSION['email']    = $row['email'];
    $_SESSION['position'] = $row['position'];

    // 🔀 แยกเส้นทางตามสิทธิ์
    if ($row['position'] === 'admin') {
        header("Location: dashboard.php");
    } else {
        header("Location: profile.php");
    }
    exit();

} else {
    echo "<script>alert('Username หรือ Password ไม่ถูกต้อง'); window.history.back();</script>";
}

mysqli_stmt_close($stmt);
mysqli_close($connect);
?>
