<?php
// Main landing page and survey logic.
require_once 'includes/functions.php';

$token = $_GET['token'] ?? ($_SESSION['token'] ?? null);
if (!$token) {
    die("Error: No survey token provided. Please use the link provided to you.");
}

$respondent = getRespondentByToken($pdo, $token);
if (!$respondent) {
    die("Error: Invalid or expired survey token.");
}

if ($respondent['status'] === 'completed') {
    die("Error: You have already completed this survey. Thank you!");
}

$_SESSION['token'] = $token;
$_SESSION['respondent_id'] = $respondent['id'];

// Default step to 'A'
$step = $_GET['step'] ?? 'A';
$sections = ['A', 'B', 'C', 'D', 'E'];
if (!in_array($step, $sections)) {
    $step = 'A';
}

// Logic for processing each step
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'q_') === 0) {
            $question_id = substr($key, 2);
            saveResponse($pdo, $respondent['id'], $step, $question_id, $value);
        }
    }

    // Move to next step or finish
    $currentIndex = array_search($step, $sections);
    if ($currentIndex < count($sections) - 1) {
        header("Location: index.php?step=" . $sections[$currentIndex + 1]);
        exit;
    } else {
        // Final Step: Complete the survey
        $stmt = $pdo->prepare("UPDATE respondents SET status = 'completed', completed_at = NOW() WHERE id = :id");
        $stmt->execute(['id' => $respondent['id']]);
        header("Location: finish.php");
        exit;
    }
}

// Get saved responses for this step
$saved = getSavedResponses($pdo, $respondent['id'], $step);

// Section questions definition
$survey_data = [
    'A' => [
        'title' => 'A. Your context',
        'questions' => [
            ['id' => 1, 'type' => 'checkbox', 'label' => '1) How do you primarily work with him? (Check all that apply.)', 'options' => ['Partner/owner', 'Executive team member', 'Board member', 'Direct report', 'Other']],
            ['id' => 2, 'type' => 'radio', 'label' => '2) How often do you interact with him?', 'options' => ['Daily', 'Weekly', 'Biweekly', 'Monthly', 'Less than monthly']]
        ]
    ],
    'B' => [
        'title' => 'B. Quick ratings (optional but helpful)',
        'subtitle' => 'Please rate each item based on what you have directly observed. Scale: 1 = Rarely / not effective, 3 = Sometimes / moderately effective, 5 = Consistently / highly effective.',
        'questions' => [
            ['id' => 1, 'type' => 'likert', 'label' => 'Communicates clearly about expectations, priorities, and decisions'],
            ['id' => 2, 'type' => 'likert', 'label' => 'Builds trust and psychological safety'],
            ['id' => 3, 'type' => 'likert', 'label' => 'Collaborates well by listening, integrating input, and sharing credit'],
            ['id' => 4, 'type' => 'likert', 'label' => 'Manages tension and conflict constructively'],
            ['id' => 5, 'type' => 'likert', 'label' => 'Follows through and supports accountability']
        ]
    ],
    'C' => [
        'title' => 'C. What’s working well',
        'questions' => [
            ['id' => 1, 'type' => 'textarea', 'label' => '3) Describe one or two specific situations where he was effective with other team members.', 'description' => 'What did he do or say? What was the impact on you, others, or results? What should he continue doing?']
        ]
    ],
    'D' => [
        'title' => 'D. Where improvement would help most',
        'questions' => [
            ['id' => 1, 'type' => 'textarea', 'label' => '4) Describe one or two specific situations where he was less effective or where improvement would help most.', 'description' => 'What did you observe him do or say — or not do? What was the impact? What would better look like next time in that same situation? Be as specific as you can.'],
            ['id' => 2, 'type' => 'textarea', 'label' => '5) If he changed just one behavior that would most improve his effectiveness with others, what should it be — and why?', 'description' => 'Please describe the behavior and the likely impact of that change.']
        ]
    ],
    'E' => [
        'title' => 'E. Other factors to consider',
        'questions' => [
            ['id' => 1, 'type' => 'textarea', 'label' => '6) What conditions bring out his best work with others?', 'description' => 'Examples: time pressure, unclear roles, certain stakeholders, meeting formats, or decision types.'],
            ['id' => 2, 'type' => 'textarea', 'label' => '7) Anything else he should consider to help him succeed with colleagues or team dynamics? (Optional)']
        ]
    ]
];

$current_data = $survey_data[$step];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Justin Curphy - Mini 360 Feedback Survey</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Justin Curphy</h1>
        <h2>Mini 360 Feedback Survey</h2>
        <p>Estimated completion time: 5–7 minutes</p>
    </div>

    <div class="step-indicator">
        <?php foreach ($sections as $s): ?>
            <div class="step <?php echo $step === $s ? 'active' : ''; ?>"><?php echo $s; ?></div>
        <?php endforeach; ?>
    </div>

    <form method="POST">
        <h3><?php echo $current_data['title']; ?></h3>
        <?php if (isset($current_data['subtitle'])): ?>
            <p><em><?php echo $current_data['subtitle']; ?></em></p>
        <?php endif; ?>

        <?php foreach ($current_data['questions'] as $q): ?>
            <div class="question">
                <label><?php echo $q['label']; ?></label>
                <?php if (isset($q['description'])): ?>
                    <p><small><?php echo $q['description']; ?></small></p>
                <?php endif; ?>

                <?php if ($q['type'] === 'checkbox'): ?>
                    <?php foreach ($q['options'] as $opt): ?>
                        <input type="checkbox" name="q_<?php echo $q['id']; ?>[]" value="<?php echo $opt; ?>" <?php echo isset($saved[$q['id']]) && in_array($opt, explode(',', $saved[$q['id']])) ? 'checked' : ''; ?>> <?php echo $opt; ?><br>
                    <?php endforeach; ?>

                <?php elseif ($q['type'] === 'radio'): ?>
                    <?php foreach ($q['options'] as $opt): ?>
                        <input type="radio" name="q_<?php echo $q['id']; ?>" value="<?php echo $opt; ?>" <?php echo isset($saved[$q['id']]) && $saved[$q['id']] === $opt ? 'checked' : ''; ?>> <?php echo $opt; ?><br>
                    <?php endforeach; ?>

                <?php elseif ($q['type'] === 'likert'): ?>
                    <div class="likert-scale">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <label><input type="radio" name="q_<?php echo $q['id']; ?>" value="<?php echo $i; ?>" <?php echo isset($saved[$q['id']]) && (int)$saved[$q['id']] === $i ? 'checked' : ''; ?>> <?php echo $i; ?></label>
                        <?php endfor; ?>
                    </div>

                <?php elseif ($q['type'] === 'textarea'): ?>
                    <textarea name="q_<?php echo $q['id']; ?>" rows="5" style="width:100%"><?php echo $saved[$q['id']] ?? ''; ?></textarea>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <div style="margin-top:20px; display: flex; justify-content: space-between;">
            <?php
            $currentIndex = array_search($step, $sections);
            if ($currentIndex > 0): ?>
                <a href="index.php?step=<?php echo $sections[$currentIndex - 1]; ?>" class="btn btn-secondary">Previous</a>
            <?php else: ?>
                <div></div>
            <?php endif; ?>

            <button type="submit" class="btn"><?php echo $step === 'E' ? 'Finish' : 'Next'; ?></button>
        </div>
    </form>
</div>

<footer>
    Aspen Family Business Group &copy; <?php echo date('Y'); ?>
</footer>
</body>
</html>
