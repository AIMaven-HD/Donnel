<?php
// Since I cannot download libraries, I am providing the integration structure
// that uses Dompdf. The user will be instructed to install it via Composer
// or by uploading the library to the vendor directory.

/*
// Suggested composer command:
// composer require dompdf/dompdf
*/

require_once 'vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;

function generatePdfReport($pdo, $respondent_id) {
    require_once 'includes/report_logic.php';
    $html = generateReportHtml($pdo, $respondent_id);

    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    return $dompdf->output();
}
?>
