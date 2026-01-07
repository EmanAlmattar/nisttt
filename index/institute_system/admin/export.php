<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1){
    die("<div style='font-family:Poppins,sans-serif;text-align:center;margin-top:50px;'>
    <span style='color:#ff6b6b;font-size:18px;'>❌ هذه الصفحة خاصة بالمدير فقط</span></div>");
}

include "../config/db.php";

// استعلام التقارير
$sql = "SELECT event_desc, event_time FROM simple_log ORDER BY event_time DESC";
$result = mysqli_query($conn, $sql);

// حفظ كل النتائج في مصفوفة لاستخدامها أكثر من مرة
$rows = [];
while($r = mysqli_fetch_assoc($result)){
    $rows[] = $r;
}

$type = $_GET['type'] ?? 'excel';

if($type == 'excel'){
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=report.xls");
    echo "وصف الحدث\tوقت الحدث\n";
    foreach($rows as $row){
        echo $row['event_desc'] . "\t" . $row['event_time'] . "\n";
    }
    exit;

}elseif($type == 'pdf'){
    require('../vendor/fpdf/fpdf.php'); 
    $pdf = new FPDF('P','mm','A4');
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',16);
    $pdf->Cell(0,10,'تقرير النظام',0,1,'C');
    $pdf->Ln(5);
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(140,10,'وصف الحدث',1);
    $pdf->Cell(50,10,'وقت الحدث',1);
    $pdf->Ln();
    $pdf->SetFont('Arial','',12);
    foreach($rows as $row){
        $pdf->Cell(140,10,$row['event_desc'],1);
        $pdf->Cell(50,10,$row['event_time'],1);
        $pdf->Ln();
    }
    $pdf->Output('D','report.pdf');
    exit;

}else{
    die("نوع التصدير غير مدعوم");
}
?>
