<?php
include '../config/Database.php';

$format = $_POST['format'];
$start  = $_POST['start_date'];
$end    = $_POST['end_date'];

if($format === 'pdf'){
    // PDF export
    header("Location: ../controller/export_report_pdf.php?start=$start&end=$end");
    exit;
}

if($format === 'excel'){
    // Excel export
    header("Location: ../controller/export_report_excel.php?start=$start&end=$end");
    exit;
}
?>