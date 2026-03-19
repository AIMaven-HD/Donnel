<?php
// Function to update the responses into a more detailed format for reports.
function getFullSurveyData($pdo, $respondent_id) {
    $stmt = $pdo->prepare("SELECT section, question_id, answer FROM responses WHERE respondent_id = :rid ORDER BY section, question_id");
    $stmt->execute(['rid' => $respondent_id]);
    $responses = $stmt->fetchAll();

    // Mapping based on index.php survey data
    $survey_data = [
        'A' => [
            'title' => 'A. Your context',
            'questions' => [
                1 => '1) How do you primarily work with him?',
                2 => '2) How often do you interact with him?'
            ]
        ],
        'B' => [
            'title' => 'B. Quick ratings (optional but helpful)',
            'questions' => [
                1 => 'Communicates clearly about expectations, priorities, and decisions',
                2 => 'Builds trust and psychological safety',
                3 => 'Collaborates well by listening, integrating input, and sharing credit',
                4 => 'Manages tension and conflict constructively',
                5 => 'Follows through and supports accountability'
            ]
        ],
        'C' => [
            'title' => 'C. What’s working well',
            'questions' => [
                1 => '3) Describe one or two specific situations where he was effective with other team members.'
            ]
        ],
        'D' => [
            'title' => 'D. Where improvement would help most',
            'questions' => [
                1 => '4) Describe one or two specific situations where he was less effective or where improvement would help most.',
                2 => '5) If he changed just one behavior that would most improve his effectiveness with others, what should it be — and why?'
            ]
        ],
        'E' => [
            'title' => 'E. Other factors to consider',
            'questions' => [
                1 => '6) What conditions bring out his best work with others?',
                2 => '7) Anything else he should consider to help him succeed with colleagues or team dynamics?'
            ]
        ]
    ];

    $report_data = [];
    foreach ($responses as $r) {
        $section = $r['section'];
        $qid = (int)$r['question_id'];
        $answer = $r['answer'];

        if (!isset($report_data[$section])) {
            $report_data[$section] = [
                'title' => $survey_data[$section]['title'],
                'responses' => []
            ];
        }

        $report_data[$section]['responses'][] = [
            'question' => $survey_data[$section]['questions'][$qid] ?? 'Unknown Question',
            'answer' => $answer
        ];
    }

    return $report_data;
}
?>
