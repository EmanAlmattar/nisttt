<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1){
    die("<div style='text-align:center;margin-top:50px;color:#ff6b6b;font-family:Poppins,sans-serif;'>❌ هذه الصفحة خاصة بالمدير فقط</div>");
}

$message = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role_id = $_POST['role_id'];

    $sql = "INSERT INTO users (username,password,role_id) VALUES ('$username','$password','$role_id')";
    if($conn->query($sql) === TRUE){
        // تسجيل الحدث
        $user_id = $_SESSION['user_id'];
        $desc = "تم إضافة مستخدم جديد: $username";
        $action_type = "إضافة مستخدم";
        $conn->query("INSERT INTO system_logs (user_id,action_type,description) VALUES ($user_id,'$action_type','$desc')");

        // رسالة نجاح للإشعار
        $message = "تم إضافة المستخدم بنجاح ✅";
    } else {
        $message = "❌ حدث خطأ أثناء إضافة المستخدم";
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>إضافة مستخدم جديد</title>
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
<h2>إضافة مستخدم جديد</h2>

<form method="post">
<input type="text" name="username" placeholder="اسم المستخدم" required>
<input type="password" name="password" placeholder="كلمة المرور" required>
<select name="role_id" required>
<option value="1">مدير</option>
<option value="2">موظف</option>
<option value="3">مدرس</option>
</select>
<button type="submit">إضافة المستخدم</button>
</form>

<a class="back" href="dashboard.php">⬅ العودة للوحة التحكم</a>
</div>

<!-- إشعار Toast -->
<div id="toast" class="toast <?= strpos($message,'❌') !== false ? 'error' : '' ?>">
    <?= $message ?>
</div>

<script>
// إظهار الإشعار إذا كان هناك رسالة
<?php if($message != ''): ?>
let toast = document.getElementById("toast");
toast.classList.add("show");
setTimeout(()=>{ toast.classList.remove("show"); }, 4000);
<?php endif; ?>
</script>
</body>
</html>
