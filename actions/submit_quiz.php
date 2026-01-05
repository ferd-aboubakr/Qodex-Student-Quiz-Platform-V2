<?php
require_once '../config/database.php';
require_once '../classes/Database.php';
require_once '../classes/Security.php';
require_once '../classes/Question.php';
require_once '../classes/Result.php';

// Sécurité : Seuls les étudiants peuvent soumettre
Security::requireStudent();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Vérifier le token CSRF
    if (!isset($_POST['csrf_token']) || !Security::verifyCSRFToken($_POST['csrf_token'])) {
        die("Erreur de sécurité : Token invalide.");
    }

    $quizId = intval($_POST['quiz_id']);
    $etudiantId = $_SESSION['user_id'];
    $reponsesEtudiant = $_POST['answer'] ?? []; // Tableau [question_id => choix]

    $questionObj = new Question();
    $questionsOptions = $questionObj->getAllByQuiz($quizId);
    
    $totalQuestions = count($questionsOptions);
    $score = 0;

    // 2. Calcul du score
    foreach ($questionsOptions as $q) {
        $idQ = $q['id'];
        $bonneReponse = $q['correct_option'];
        
        // Si l'étudiant a répondu et que c'est juste
        if (isset($reponsesEtudiant[$idQ]) && intval($reponsesEtudiant[$idQ]) === intval($bonneReponse)) {
            $score++;
        }
    }

    // 3. Enregistrement en base de données
    $resultObj = new Result();
    $resultId = $resultObj->save($quizId, $etudiantId, $score, $totalQuestions);

    if ($resultId) {
        // Redirection vers une page de succès ou les résultats
        $_SESSION['quiz_success'] = "Bravo ! Vous avez terminé le quiz.";
        header("Location: ../pages/student/mes_resultats.php");
        exit();
    } else {
        die("Erreur lors de l'enregistrement du résultat.");
    }
} else {
    header("Location: ../pages/student/available_quizzes.php");
    exit();
}