<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1){
    die("❌ هذه الصفحة خاصة بالمدير فقط");
}

include "../config/db.php";

$backup_dir = "../backup";

// إنشاء النسخة الاحتياطية عند الضغط
if(isset($_POST['backup_now'])){
    $db_name = "institute";
    $db_user = "root";
    $db_pass = ""; // كلمة مرور لو موجودة
    $date = date('Y-m-d_H-i-s');
    $backup_file = "$backup_dir/institute_backup_$date.sql";

    $mysqldump = "C:/xampp/mysql/bin/mysqldump.exe";

    $command = "\"$mysqldump\" -u $db_user";
    if($db_pass != "") $command .= " -p$db_pass";
    $command .= " $db_name > \"$backup_file\"";

    shell_exec($command);

    $message = (file_exists($backup_file)) ? "✅ تم إنشاء النسخة الاحتياطية بنجاح" : "❌ فشل إنشاء النسخة";
}

// الحصول على كل النسخ الموجودة
$files = glob($backup_dir."/*.sql");
rsort($files); // أحدث النسخ أولاً
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>النسخ الاحتياطي واسترجاع النسخ</title>
<style>
body{font-family:'Poppins',sans-serif;margin:0;padding:0;direction:rtl;background:#f0f2f5;}
.container{max-width:1000px;margin:50px auto;padding:20px;}
h2{text-align:center;color:#ff6b81;margin-bottom:20px;}
form button{padding:15px 25px;border:none;border-radius:12px;background:linear-gradient(45deg,#ff6b81,#ff4757);color:#fff;font-size:18px;cursor:pointer;transition:0.3s;margin-bottom:20px;}
form button:hover{transform:scale(1.05);}
.backup-list{background:#fff;padding:20px;border-radius:15px;box-shadow:0 8px 20px rgba(0,0,0,0.2);}
.backup-item{display:flex;justify-content:space-between;padding:12px;margin-bottom:10px;border-radius:10px;background:#2f3542;color:#fff;align-items:center;}
.backup-item button{background:#1e90ff;border:none;padding:8px 15px;border-radius:8px;color:#fff;cursor:pointer;transition:0.3s;}
.backup-item button:hover{background:#3742fa;}
.message{text-align:center;font-weight:600;margin-bottom:15px;color:#2ed573;}
a.back{display:block;text-align:center;margin-top:20px;color:#ff6b81;text-decoration:none;}
</style>
</head>
<body>
<div class="container">
<h2>النسخ الاحتياطي واسترجاع النسخ</h2>

<?php if(isset($message)) echo "<div class='message'>$message</div>"; ?>

<!-- زر إنشاء نسخة احتياطية -->
<form method="post" action="">
<button type="submit" name="backup_now">💾 إنشاء نسخة احتياطية الآن</button>
</form>

<!-- قائمة النسخ -->
<div class="backup-list">
<?php if(count($files) == 0) echo "<p>لا توجد نسخ احتياطية حالياً</p>"; ?>
<?php foreach($files as $file): 
    $name = basename($file);
?>
<div class="backup-item">
<span><?= $name ?></span>
<form method="post" action="restore.php">
<input type="hidden" name="restore_file" value="<?= $name ?>">
<button type="submit">استرجاع النسخة</button>
</form>
</div>
<?php endforeach; ?>
</div>

<a href="dashboard.php" class="back">⬅ الرجوع للوحة التحكم</a>
</div>
</body>
</html>
