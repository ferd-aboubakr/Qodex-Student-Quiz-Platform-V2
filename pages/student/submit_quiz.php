<?php
require_once '../../config/database.php';
require_once '../../classes/Database.php';
require_once '../../classes/Security.php';
require_once '../../classes/Question.php';
require_once '../../classes/Result.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit();
}

$quizId = intval($_POST['quiz_id'] ?? 0);
$answers = $_POST['answers'] ?? []; // Format: [question_id => selected_option]
$studentId = $_SESSION['user_id'];

if ($quizId <= 0 || empty($answers)) {
    echo json_encode(['success' => false, 'message' => 'Données incomplètes']);
    exit();
}

$questionObj = new Question();
$allQuestions = $questionObj->getAllByQuiz($quizId);
$totalQuestions = count($allQuestions);
$score = 0;

foreach ($allQuestions as $q) {
    $qId = $q['id'];
    if (isset($answers[$qId]) && intval($answers[$qId]) === intval($q['correct_option'])) {
        $score++;
    }
}

$resultObj = new Result();
$saveResult = $resultObj->save($quizId, $studentId, $score, $totalQuestions);

if ($saveResult) {
    echo json_encode([
        'success' => true,
        'score' => $score,
        'total' => $totalQuestions,
        'percentage' => round(($score / $totalQuestions) * 100, 1)
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'enregistrement']);
}