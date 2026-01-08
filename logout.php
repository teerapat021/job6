<?php
session_start();
$_SESSION = [];
session_destroy();

/* redirect แบบ absolute */
header("Location: http://localhost/021/login.php");
exit();
?>
