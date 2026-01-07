<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1){
    die("❌ هذه الصفحة خاصة بالمدير فقط");
}

include "../config/db.php";

// القيم الافتراضية
$where = [];
$params = [];

// فلترة حسب التاريخ
if(isset($_POST['filter'])){
    $from_date = $_POST['from_date'] ?? '';
    $to_date   = $_POST['to_date'] ?? '';
    $event_type = $_POST['event_type'] ?? '';

    if($from_date != '') $where[] = "DATE(event_time) >= '$from_date'";
    if($to_date != '')   $where[] = "DATE(event_time) <= '$to_date'";
    if($event_type != '') $where[] = "event_desc LIKE '%$event_type%'";
}

// بناء الاستعلام
$sql = "SELECT event_desc, event_time FROM simple_log";
if(count($where) > 0){
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY event_time DESC";

$result = mysqli_query($conn,$sql);

// احصائيات
$today_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as cnt FROM simple_log WHERE DATE(event_time)=CURDATE()"))['cnt'];
$month_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as cnt FROM simple_log WHERE MONTH(event_time)=MONTH(CURDATE()) AND YEAR(event_time)=YEAR(CURDATE())"))['cnt'];
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>التقارير المتقدمة</title>
<style>
body{font-family:'Poppins',sans-serif;margin:0;padding:0;direction:rtl;background:#f0f2f5;}
.container{max-width:1000px;margin:50px auto;padding:20px;}
h2{text-align:center;color:#ff6b81;margin-bottom:20px;}
.stats{display:flex;gap:20px;margin-bottom:20px;justify-content:center;}
.stat-card{background:#2f3542;color:#fff;padding:15px 25px;border-radius:15px;flex:1;text-align:center;}
form{background:#fff;padding:20px;border-radius:15px;box-shadow:0 8px 20px rgba(0,0,0,0.2);margin-bottom:30px;text-align:center;}
form input, form select{padding:12px;margin:10px 5px;border-radius:10px;border:1px solid #ccc;font-size:16px;}
form button{padding:12px 25px;background:linear-gradient(45deg,#ff6b81,#ff4757);border:none;color:#fff;border-radius:12px;font-weight:600;cursor:pointer;transition:0.3s;}
form button:hover{transform:scale(1.05);}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 8px 20px rgba(0,0,0,0.2);}
th,td{padding:12px;text-align:center;border-bottom:1px solid #ccc;}
th{background:#2f3542;color:#fff;}
a.export{display:inline-block;margin:10px 5px;padding:10px 20px;background:#1e90ff;color:#fff;border-radius:12px;text-decoration:none;transition:0.3s;}
a.export:hover{background:#3742fa;}
a.back{display:block;text-align:center;margin-top:20px;color:#ff6b81;text-decoration:none;}
</style>
</head>
<body>
<div class="container">
<h2>التقارير المتقدمة</h2>

<!-- احصائيات -->
<div class="stats">
<div class="stat-card">عدد الأحداث اليوم: <?= $today_count ?></div>
<div class="stat-card">عدد الأحداث هذا الشهر: <?= $month_count ?></div>
</div>

<!-- نموذج الفلترة -->
<form method="post">
<label>من تاريخ: <input type="date" name="from_date"></label>
<label>إلى تاريخ: <input type="date" name="to_date"></label>
<label>نوع الحدث: <input type="text" name="event_type" placeholder="أدخل كلمة مفتاحية"></label>
<br>
<button type="submit" name="filter">فلترة</button>
</form>

<!-- أزرار التصدير -->

<a href="export.php?type=excel" class="export">تصدير Excel</a>



<!-- عرض النتائج -->
<table>
<tr><th>وصف الحدث</th><th>وقت الحدث</th></tr>
<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?= $row['event_desc'] ?></td>
<td><?= $row['event_time'] ?></td>
</tr>
<?php } ?>
</table>

<a href="dashboard.php" class="back">⬅ الرجوع للوحة التحكم</a>
</div>
</body>
</html>
