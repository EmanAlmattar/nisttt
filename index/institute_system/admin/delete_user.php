<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    die("❌ يجب تسجيل الدخول أولاً");
}

include "../config/db.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM users WHERE id=$id");

header("Location: users.php");
exit;
