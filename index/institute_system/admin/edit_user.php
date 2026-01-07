<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1){
    die("<div style='text-align:center;margin-top:50px;color:#ff6b6b;font-family:Poppins,sans-serif;'>❌ هذه الصفحة خاصة بالمدير فقط</div>");
}

// جلب بيانات المستخدم للتعديل
if(!isset($_GET['id'])){
    die("❌ لم يتم تحديد المستخدم للتعديل");
}
$user_id_edit = (int)$_GET['id'];
$result = $conn->query("SELECT * FROM users WHERE id = $user_id_edit");
if($result->num_rows != 1){
    die("❌ المستخدم غير موجود");
}
$user_data = $result->fetch_assoc();

$message = '';

// حفظ التعديلات
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role_id = $_POST['role_id'];

    if($password != '') {
        $sql = "UPDATE users SET username='$username', password='$password', role_id='$role_id' WHERE id=$user_id_edit";
    } else {
        $sql = "UPDATE users SET username='$username', role_id='$role_id' WHERE id=$user_id_edit";
    }

    if($conn->query($sql) === TRUE){
        // تسجيل الحدث
        $admin_id = $_SESSION['user_id'];
        $desc = "تم تعديل المستخدم: $username";
        $action_type = "تعديل مستخدم";
        $conn->query("INSERT INTO system_logs (user_id, action_type, description) VALUES ($admin_id,'$action_type','$desc')");

        $message = "✅ تم حفظ التعديلات بنجاح";
        // تحديث البيانات للعرض
        $user_data['username'] = $username;
        $user_data['role_id'] = $role_id;
        if($password != '') $user_data['password'] = $password;
    } else {
        $message = "❌ حدث خطأ أثناء حفظ التعديلات";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تعديل المستخدم</title>
<style>
body{font-family:'Poppins',sans-serif;background:#f0f2f5;direction:rtl;margin:0;padding:0;}
.container{max-width:700px;margin:50px auto;padding:20px;}
h2{text-align:center;color:#ff6b81;}
form{background:#fff;padding:30px;border-radius:20px;box-shadow:0 8px 25px rgba(0,0,0,0.2);}
input, select{width:100%;padding:12px;margin:10px 0;border-radius:12px;border:1px solid #ccc;font-size:16px;}
button{width:100%;padding:15px;background:linear-gradient(45deg,#ff6b81,#ff4757);border:none;color:#fff;font-size:18px;border-radius:15px;cursor:pointer;transition:0.3s;}
button:hover{transform:scale(1.05);background:linear-gradient(45deg,#ff4757,#ff6b81);}
a.back{text-decoration:none;color:#fff;background:#57606f;padding:12px 25px;border-radius:12px;display:inline-block;margin-top:20px;}
a.back:hover{background:#747d8c;}
/* إشعار Toast */
.toast{
    visibility: hidden;
    min-width: 250px;
    background-color: #2ed573;
    color: #fff;
    text-align: center;
    border-radius: 12px;
    padding: 15px;
    position: fixed;
    z-index: 1000;
    right: 30px;
    top: 30px;
    font-size: 16px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    opacity: 0;
    transition: opacity 0.5s, top 0.5s;
}
.toast.show{
    visibility: visible;
    opacity: 1;
    top: 50px;
}
.toast.error{background-color:#ff4757;}
</style>
</head>
<body>
<div class="container">
<h2>تعديل المستخدم</h2>

<form method="post">
<input type="text" name="username" placeholder="اسم المستخدم" value="<?= htmlspecialchars($user_data['username']) ?>" required>
<input type="password" name="password" placeholder="كلمة المرور (اتركيها فارغة إذا لم تتغير)">
<select name="role_id" required>
<option value="1" <?= $user_data['role_id']==1?'selected':'' ?>>مدير</option>
<option value="2" <?= $user_data['role_id']==2?'selected':'' ?>>موظف</option>
<option value="3" <?= $user_data['role_id']==3?'selected':'' ?>>مدرس</option>
</select>
<button type="submit">حفظ التعديلات</button>
</form>

<a class="back" href="manage_users.php">⬅ العودة لإدارة المستخدمين</a>
</div>

<!-- إشعار Toast -->
<?php if($message != ''): ?>
<div id="toast" class="toast <?= strpos($message,'❌')!==false?'error':'' ?>">
    <?= $message ?>
</div>
<script>
let toast = document.getElementById("toast");
toast.classList.add("show");
setTimeout(()=>{ toast.classList.remove("show"); }, 4000);
</script>
<?php endif; ?>
</body>
</html>
