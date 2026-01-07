<?php
session_start();
if(!isset($_SESSION['user_id'])){
    die("❌ يجب تسجيل الدخول أولاً");
}
include "../config/db.php";

// جلب عدد المستخدمين وعدد التقارير وعدد النسخ الاحتياطية
$user_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM users"))['total'];
$report_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM simple_log"))['total'];
$backup_dir = "../backup";
$backup_count = count(glob($backup_dir."/*.sql"));
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>لوحة تحكم المدير - واجهة جديدة</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

body{
    font-family:'Poppins',sans-serif;
    margin:0; padding:0; direction:rtl;
    background: linear-gradient(135deg,#1e1e2f,#3e3e5c);
    color:#f5f6fa;
}

/* ترحيب */
header{
    text-align:center;
    padding:40px 20px;
}
header h1{
    font-size:38px; color:#ff6b81;
    margin-bottom:10px;
}
header p{
    font-size:18px; color:#2ed573;
}

/* شبكة البطاقات الاحصائية */
.stats{
    display:flex;
    justify-content:center;
    gap:25px;
    flex-wrap:wrap;
    margin-bottom:50px;
}
.stats .card{
    background: linear-gradient(145deg,#ff6b81,#ff4757);
    padding:30px;
    border-radius:20px;
    width:220px;
    text-align:center;
    box-shadow:0 8px 25px rgba(0,0,0,0.3);
    transition:0.4s;
}
.stats .card:hover{
    transform:translateY(-10px) scale(1.05);
    box-shadow:0 15px 35px rgba(0,0,0,0.5);
}
.stats .card h2{
    font-size:36px; margin:10px 0;
}
.stats .card p{
    font-size:18px; margin:0;
}

/* شبكة البطاقات العمليات */
.actions{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:25px;
    max-width:1000px;
    margin:0 auto 50px auto;
}
.actions .card{
    background:#2f3542;
    border-radius:20px;
    padding:40px 20px;
    text-align:center;
    font-weight:600;
    font-size:20px;
    cursor:pointer;
    color:#fff;
    transition:0.4s;
}
.actions .card:hover{
    transform:translateY(-10px) scale(1.05);
    box-shadow:0 15px 25px rgba(0,0,0,0.5);
}
.actions .card span{
    font-size:40px;
    display:block;
    margin-bottom:10px;
    color:#ff6b81;
}

/* زر تسجيل خروج */
.logout{
    display:block;
    width:200px;
    margin:0 auto 50px auto;
    padding:15px;
    background:#ff4757;
    text-align:center;
    border-radius:15px;
    text-decoration:none;
    color:#fff;
    font-weight:600;
    transition:0.3s;
}
.logout:hover{
    transform:scale(1.05);
    background:#ff6b81;
}
</style>
</head>
<body>

<header>
<h1>المعهد الوطني للعلوم والتكنولوجيا</h1>
<p>مرحبًا بك في لوحة تحكم المدير</p>
</header>

<div class="stats">
<div class="card">
<h2><?= $user_count ?></h2>
<p>عدد المستخدمين</p>
</div>
<div class="card">
<h2><?= $report_count ?></h2>
<p>عدد التقارير</p>
</div>
<div class="card">
<h2><?= $backup_count ?></h2>
<p>عدد النسخ الاحتياطية</p>
</div>
</div>

<div class="actions">
<a href="add_user.php" class="card"><span>➕</span> إضافة مستخدم</a>
<a href="manage_users.php" class="card"><span>👥</span> إدارة المستخدمين</a>
<a href="permissions.php" class="card"><span>🔐</span> إدارة الصلاحيات</a>
<a href="reports.php" class="card"><span>📊</span> عرض التقارير</a>
<a href="backup.php" class="card"><span>💾</span> النسخ الاحتياطي</a>
</div>

<a href="../auth/logout.php" class="logout">تسجيل خروج</a>

</body>
</html>
