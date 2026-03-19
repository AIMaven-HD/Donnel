<?php
// Since I cannot download libraries, I am providing the integration structure
// that uses PHPMailer. The user will be instructed to install it via Composer
// or by uploading the library to the vendor directory.

/*
// Suggested composer command:
// composer require phpmailer/phpmailer
*/

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'vendor/autoload.php';

function sendReportEmail($respondent_id, $pdf_content) {
    $mail = new PHPMailer(true);

    try {
        // SMTP Settings
        // The user will need to configure these in their Hostinger environment.
        $mail->isSMTP();
        $mail->Host       = 'smtp.hostinger.com'; // or your SMTP host
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your_email@aspenfamilybusiness.com';
        $mail->Password   = 'your_smtp_password';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('no-reply@aspenfamilybusiness.com', 'Aspen Survey System');
        $mail->addAddress('donnel@aspenfamilybusiness.com');

        // Attachments
        $mail->addStringAttachment($pdf_content, "Justin_Curphy_360_Report_{$respondent_id}.pdf");

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Individual Survey Report - Justin Curphy Mini 360";
        $mail->Body    = "Please find the individual feedback report for respondent ID: {$respondent_id} attached as a PDF.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Log error if needed: $mail->ErrorInfo
        return false;
    }
}
?>
