<?php
require_once 'includes/db.php';

// SIMPLE PASSWORD CHECK for basic security (Replace with a stronger password)
$password = "aspen-360-admin";
if (!isset($_GET['pw']) || $_GET['pw'] !== $password) {
    die("Access Denied: Please use the correct password parameter to generate tokens.");
}

function generateRandomToken($length = 16) {
    return bin2hex(random_bytes($length));
}

$tokens = [];
for ($i = 1; $i <= 6; $i++) {
    $token = generateRandomToken();
    $tokens[] = $token;
    $stmt = $pdo->prepare("INSERT INTO respondents (token) VALUES (:token)");
    $stmt->execute(['token' => $token]);
}

echo "Created 6 unique tokens:\n";
foreach ($tokens as $token) {
    echo "index.php?token=$token\n";
}
?>
