<?php
session_start();
if(isset($_SESSION['user_id'])){
    header("Location: admin/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>المعهد الوطني للعلوم والتكنولوجيا</title>
<style>
body {
    background:#1e1e2f;
    font-family:'Segoe UI',sans-serif;
    color:#f5f6fa;
    text-align:center;
    padding-top:100px;
}
h1 {font-size:40px; color:#ff6b6b;}
img {width:150px; margin-bottom:20px;}
a {
    display:inline-block;
    margin-top:20px;
    padding:12px 25px;
    background:#ff4757;
    color:#fff;
    text-decoration:none;
    border-radius:12px;
}
a:hover {background:#ff6b6b;}
</style>
</head>
<body>
<img src="logo.png" alt="شعار المعهد">
<h1>المعهد الوطني للعلوم والتكنولوجيا</h1>
<a href="auth/login.php">تسجيل الدخول</a>
</body>
</html>
