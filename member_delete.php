<?php
session_start();
include_once 'connect.php';

if ($_SESSION['position'] !== 'admin') {
    header("Location: profile.php");
    exit();
}

$id = $_GET['id'];
mysqli_query($connect, "DELETE FROM members WHERE mem_ID=$id");

header("Location: member.php");
