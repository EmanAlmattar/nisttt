<?php
session_start();
include "../config/db.php";

if(isset($_SESSION['user_id'])){
    header("Location: ../admin/dashboard.php");
    exit;
}

$error = '';
if(isset($_GET['error'])){
    $error = "❌ اسم المستخدم أو كلمة المرور غير صحيحة";
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = $conn->real_escape_string($_POST['username']);
    $password = $conn->real_escape_string($_POST['password']);

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if($result && $result->num_rows === 1){
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role_id'] = $user['role_id'];
        header("Location: ../admin/dashboard.php");
        exit;
    } else {
        header("Location: login.php?error=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تسجيل الدخول | المعهد الوطني</title>

<style>
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#1e1e2f;
    font-family:'Segoe UI',sans-serif;
    direction:rtl;
    color:#f5f6fa;
}

.login-box{
    background:#2f3542;
    width:380px;
    padding:35px 30px;
    border-radius:18px;
    box-shadow:0 15px 30px rgba(0,0,0,0.4);
    text-align:center;
    transition:0.3s;
}

.login-box:hover{
    transform:translateY(-5px);
}

.login-box img{
    width:110px;
    margin-bottom:15px;
}

.login-box h1{
    margin:10px 0 25px;
    color:#ff6b6b;
    font-size:26px;
}

.login-box input{
    width:100%;
    padding:14px;
    margin-bottom:15px;
    border:none;
    border-radius:12px;
    font-size:15px;
    outline:none;
    background:#1e272e;
    color:#fff;
}

.login-box input::placeholder{
    color:#b2bec3;
}

.login-box button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:14px;
    background:linear-gradient(45deg,#ff4757,#ff6b6b);
    color:#fff;
    font-size:17px;
    cursor:pointer;
    transition:0.3s;
}

.login-box button:hover{
    transform:scale(1.05);
    background:linear-gradient(45deg,#ff6b6b,#ff4757);
}

.error{
    background:#c0392b;
    padding:10px;
    border-radius:10px;
    margin-bottom:15px;
    font-size:14px;
}
</style>
</head>

<body>

<div class="login-box">
    <img src="logo.png" alt="شعار المعهد">
    <h1>المعهد الوطني للعلوم والتكنولوجيا</h1>

    <?php if($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="username" placeholder="اسم المستخدم" required>
        <input type="password" name="password" placeholder="كلمة المرور" required>
        <button type="submit">تسجيل الدخول</button>
    </form>
</div>

</body>
</html>
