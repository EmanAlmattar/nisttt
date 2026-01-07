<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1){
    die("❌ هذه الصفحة خاصة بالمدير فقط");
}

if(!isset($_POST['restore_file'])){
    die("❌ لم يتم اختيار نسخة للاسترجاع");
}

include "../config/db.php";

$backup_dir = "../backup";
$restore_file = $_POST['restore_file'];
$full_path = "$backup_dir/$restore_file";

if(!file_exists($full_path)){
    die("❌ النسخة المطلوبة غير موجودة");
}

$db_name = "institute";
$db_user = "root";
$db_pass = ""; // كلمة مرور لو موجودة

// تنفيذ استرجاع النسخة
$mysql = "C:/xampp/mysql/bin/mysql.exe";
$command = "\"$mysql\" -u $db_user";
if($db_pass != "") $command .= " -p$db_pass";
$command .= " $db_name < \"$full_path\"";

$output = null;
$return_var = null;
system($command,$return_var);

$message = ($return_var == 0) ? "✅ تم استرجاع النسخة بنجاح" : "❌ فشل استرجاع النسخة";
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>استرجاع النسخ</title>
<style>
body{font-family:'Poppins',sans-serif;margin:0;padding:0;direction:rtl;background:#f0f2f5;}
.container{max-width:700px;margin:100px auto;padding:30px;background:#fff;border-radius:20px;box-shadow:0 10px 25px rgba(0,0,0,0.2);text-align:center;}
.message{font-size:20px;font-weight:600;color:#2ed573;margin-bottom:20px;}
a.back{display:inline-block;margin-top:20px;padding:12px 25px;background:#ff6b81;color:#fff;border-radius:12px;text-decoration:none;transition:0.3s;}
a.back:hover{background:#ff4757;transform:scale(1.05);}
</style>
</head>
<body>
<div class="container">
<div class="message"><?= $message ?></div>
<a href="backup.php" class="back">⬅ الرجوع لصفحة النسخ الاحتياطي</a>
</div>
</body>
</html>
