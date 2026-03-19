<?php
require_once 'includes/functions.php';
require_once 'includes/pdf_logic.php';
require_once 'includes/email_logic.php';

if (!isset($_SESSION['respondent_id'])) {
    header("Location: index.php");
    exit;
}

// Ensure the survey is marked as completed
$respondent_id = $_SESSION['respondent_id'];
$stmt = $pdo->prepare("UPDATE respondents SET status = 'completed', completed_at = NOW() WHERE id = :id");
$stmt->execute(['id' => $respondent_id]);

// Generate and send report as PDF
// Note: This requires vendor/autoload.php and the Dompdf/PHPMailer libraries.
try {
    $pdf_content = generatePdfReport($pdo, $respondent_id);
    sendReportEmail($respondent_id, $pdf_content);
} catch (Exception $e) {
    // Fail silently to the user but log in production
    error_log("Survey finish failed: " . $e->getMessage());
}

session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thank You - Justin Curphy Feedback</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container" style="text-align: center;">
    <div class="header">
        <h1>Thank You!</h1>
        <h2>Justin Curphy Mini 360 Feedback Survey</h2>
    </div>

    <p>Your feedback has been successfully submitted and a report has been sent to the administrator.</p>
    <p>We appreciate your time and thoughtful responses.</p>

    <div style="margin-top: 40px;">
        <img src="https://aspenfamilybusiness.com/wp-content/uploads/2016/01/Aspen-Logo-Final-2016-1.png" alt="Aspen Family Business Group" style="max-width: 200px;">
    </div>
</div>

<footer>
    Aspen Family Business Group &copy; <?php echo date('Y'); ?>
</footer>
</body>
</html>
