<?php
/* Shared pieces of the LSZ admission letters (Certified / Vakil). The
   content comes from Admin > Admission Letter Content (letter_template_setting). */

// 2027-01-18 -> "18th January, 2027"
function lszLetterDate($date)
{
    $ts = strtotime((string)$date);
    return $ts ? date('jS F, Y', $ts) : (string)$date;
}

// FPDF core fonts are windows-1252; keep the text as-is if it isn't UTF-8.
function lszPdfText($text)
{
    $out = @iconv('UTF-8', 'windows-1252//TRANSLIT', (string)$text);
    return $out === false ? (string)$text : $out;
}

// Fee page: school name, admin-entered heading lines, (a)..(z) rows and a computed total.
function lszLetterFeePage($pdf, $db, $tpl)
{
    $pdf->AddPage();
    $pdf->setFont('Arial', 'B', 12);
    $pdf->Cell(0, 7, "THE LAW SCHOOL OF ZANZIBAR", 0, 1, 'C');
    foreach (preg_split('/\r\n|\r|\n/', (string)$tpl['feeHeading']) as $line) {
        if (trim($line) === '') continue;
        $pdf->Cell(0, 7, lszPdfText(trim($line)), 0, 1, 'C');
    }
    $pdf->Ln(3);

    $total = 0;
    $pdf->setFont('Arial', '', 11);
    foreach ($db->parseLetterFees($tpl['fees']) as $i => $fee) {
        $label = '(' . chr(97 + $i) . ') ' . lszPdfText($fee[0]);
        $total += (float)str_replace(',', '', $fee[1]);
        $pdf->Cell(6);
        $pdf->Cell(120, 8, $label, 1);
        $pdf->Cell(60, 8, $fee[1], 1, 1);
    }
    $pdf->setFont('Arial', 'B', 11);
    $pdf->Cell(6);
    $pdf->Cell(120, 8, "TOTAL", 1, 0, 'C');
    $pdf->Cell(60, 8, number_format($total, 2) . "/=", 1, 1);
}
