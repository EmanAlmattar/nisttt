<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1){
    die("❌ هذه الصفحة خاصة بالمدير فقط");
}
include "../config/db.php";

// حذف مستخدم
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
}

// جلب المستخدمين
$result = $conn->query("SELECT * FROM users");
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>إدارة المستخدمين</title>
<style>
body{font-family:'Poppins',sans-serif;margin:0;padding:0;direction:rtl;background:#f0f2f5;}
.container{max-width:900px;margin:50px auto;padding:20px;}
h2{text-align:center;color:#ff6b81;margin-bottom:20px;}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 10px 20px rgba(0,0,0,0.2);}
th,td{padding:12px;text-align:center;border-bottom:1px solid #ccc;}
th{background:#2f3542;color:#fff;}
a.edit,a.delete{padding:6px 12px;border-radius:8px;text-decoration:none;color:#fff;font-weight:600;transition:0.3s;}
a.edit{background:#1e90ff;}
a.edit:hover{background:#3742fa;}
a.delete{background:#ff4757;}
a.delete:hover{background:#ff6b81;}
a.back{display:block;text-align:center;margin-top:20px;color:#ff6b81;text-decoration:none;}
</style>
</head>
<body>
<div class="container">
<h2>إدارة المستخدمين</h2>
<table>
<tr><th>الرقم</th><th>اسم المستخدم</th><th>الدور</th><th>تعديل</th><th>حذف</th></tr>
<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['username'] ?></td>
<td><?= $row['role_id'] ?></td>
<td><a href="edit_user.php?id=<?= $row['id'] ?>" class="edit">تعديل</a></td>
<td><a href="?delete=<?= $row['id'] ?>" class="delete" onclick="return confirm('هل أنت متأكد؟')">حذف</a></td>
</tr>
<?php } ?>
</table>
<a href="dashboard.php" class="back">⬅ الرجوع للوحة التحكم</a>
</div>
</body>
</html>
