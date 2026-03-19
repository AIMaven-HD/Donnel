<?php
// Core logic for processing the survey and respondent session.
session_start();
require_once 'includes/db.php';

// Helper functions for respondents and questions.
function getRespondentByToken($pdo, $token) {
    $stmt = $pdo->prepare("SELECT * FROM respondents WHERE token = :token");
    $stmt->execute(['token' => $token]);
    return $stmt->fetch();
}

function saveResponse($pdo, $respondent_id, $section, $question_id, $answer) {
    // Handle array answers (checkboxes)
    if (is_array($answer)) {
        $answer = implode(', ', $answer);
    }

    // Check for existing response to update
    $stmt = $pdo->prepare("SELECT id FROM responses WHERE respondent_id = :rid AND section = :s AND question_id = :qid");
    $stmt->execute(['rid' => $respondent_id, 's' => $section, 'qid' => $question_id]);
    $existing = $stmt->fetch();

    if ($existing) {
        $stmt = $pdo->prepare("UPDATE responses SET answer = :ans WHERE id = :id");
        $stmt->execute(['ans' => $answer, 'id' => $existing['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO responses (respondent_id, section, question_id, answer) VALUES (:rid, :s, :qid, :ans)");
        $stmt->execute(['rid' => $respondent_id, 's' => $section, 'qid' => $question_id, 'ans' => $answer]);
    }
}

function getSavedResponses($pdo, $respondent_id, $section) {
    $stmt = $pdo->prepare("SELECT question_id, answer FROM responses WHERE respondent_id = :rid AND section = :s");
    $stmt->execute(['rid' => $respondent_id, 's' => $section]);
    $results = $stmt->fetchAll();
    $saved = [];
    foreach ($results as $row) {
        $saved[$row['question_id']] = $row['answer'];
    }
    return $saved;
}
?>
