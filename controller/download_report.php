<?php

include_once "../model/report.php";

if(isset($_POST['format'])) {
    $report = new Report();
    $result = $report->generate_report($_POST['start_date'], $_POST['end_date']);

    if($_POST['format'] == 'excel') {
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=report.xls");

        echo "Product ID\tProduct Name\tTesting Type\tResult\tDate\n";

        while ($row = $result->fetch_assoc()) {
            echo $row['product_id'] . "\t";
            echo $row['product_name'] . "\t";
            echo $row['testing_type'] . "\t";
            echo $row['test_result'] . "\t";
            echo date("Y-m-d", strtotime($row['testing_date'])) . "\n";
        }
        exit;
    }

    if($_POST['format'] == 'pdf') {
        require('../fpdf/fpdf.php');

        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial','B',12);

        $pdf->Cell(30,10,'Product ID',1);
        $pdf->Cell(50,10,'Product Name',1);
        $pdf->Cell(40,10,'Testing Type',1);
        $pdf->Cell(30,10,'Result',1);
        $pdf->Cell(30,10,'Date',1);
        $pdf->Ln();

        while ($row = $result->fetch_assoc()) {
            $pdf->SetFont('Arial','',12);
            $pdf->Cell(30,10,$row['product_id'],1);
            $pdf->Cell(50,10,$row['product_name'],1);
            $pdf->Cell(40,10,$row['testing_type'],1);
            $pdf->Cell(30,10,$row['test_result'],1);
            $pdf->Cell(30,10,date("Y-m-d", strtotime($row['testing_date'])),1);
            $pdf->Ln();
        }

        $pdf->Output('D', 'report.pdf');
        exit;
    }
}
?>