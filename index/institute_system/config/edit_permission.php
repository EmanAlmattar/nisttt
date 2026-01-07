<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1){
    die("❌ هذه الصفحة خاصة بالمدير فقط");
}

if(!isset($_GET['id'])){
    die("❌ لم يتم تحديد الصلاحية للتعديل");
}

$permission_id = (int)$_GET['id'];
$result = $conn->query("SELECT * FROM permissions WHERE id=$permission_id");

if($result->num_rows != 1){
    die("❌ الصلاحية غير موجودة");
}

$permission = $result->fetch_assoc();
$message = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['permission_name'];
    $code = $_POST['permission_code'];
    $sql = "UPDATE permissions SET permission_name='$name', permission_code='$code' WHERE id=$permission_id";
    if($conn->query($sql) === TRUE){
        $message = "✅ تم تعديل الصلاحية بنجاح";
        $permission['permission_name'] = $name;
        $permission['permission_code'] = $code;
        // تسجيل الحدث
        $desc = "تم تعديل الصلاحية: $name";
        $conn->query("INSERT INTO system_logs (user_id,action_type,description) VALUES ({$_SESSION['user_id']},'تعديل صلاحية','$desc')");
    } else {
        $message = "❌ حدث خطأ أثناء تعديل الصلاحية";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تعديل الصلاحية</title>
<style>
body{font-family:'Poppins',sans-serif;background:#f0f2f5;direction:rtl;margin:0;padding:0;}
.container{max-width:700px;margin:50px auto;padding:20px;}
h2{text-align:center;color:#ff6b81;}
form{background:#fff;padding:30px;border-radius:20px;box-shadow:0 8px 25px rgba(0,0,0,0.2);}
input{width:100%;padding:12px;margin:10px 0;border-radius:12px;border:1px solid #ccc;font-size:16px;}
button{width:100%;padding:15px;background:linear-gradient(45deg,#ff6b81,#ff4757);border:none;color:#fff;font-size:18px;border-radius:15px;cursor:pointer;transition:0.3s;}
button:hover{transform:scale(1.05);background:linear-gradient(45deg,#ff4757,#ff6b81);}
a.back{display:inline-block;margin-top:15px;background:#57606f;padding:10px 20px;color:#fff;border-radius:12px;text-decoration:none;}
a.back:hover{background:#747d8c;}
.message{text-align:center;margin:15px 0;font-weight:600;color:#2ed573;}
</style>
</head>
<body>
<div class="container">
<h2>تعديل الصلاحية</h2>

<?php if($message != ''): ?>
<div class="message"><?= $message ?></div>
<?php endif; ?>

<form method="post">
<input type="text" name="permission_name" placeholder="اسم الصلاحية" value="<?= htmlspecialchars($permission['permission_name']) ?>" required>
<input type="text" name="permission_code" placeholder="كود الصلاحية" value="<?= htmlspecialchars($permission['permission_code']) ?>" required>
<button type="submit">حفظ التعديلات</button>
</form>

<a class="back" href="manage_permissions.php">⬅ العودة لإدارة الصلاحيات</a>
</div>
</body>
</html>
