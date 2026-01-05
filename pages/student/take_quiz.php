<?php
require_once '../../config/database.php';
require_once '../../classes/Database.php';
require_once '../../classes/Security.php';
require_once '../../classes/Quiz.php';
require_once '../../classes/Question.php';

Security::requireStudent();

$quizId = intval($_GET['id'] ?? 0);
$quizObj = new Quiz();
$quiz = $quizObj->getById($quizId);

// Sécurité : Vérifier si le quiz existe et est actif
if (!$quiz || !$quiz['is_active']) {
    header('Location: available_quizzes.php');
    exit();
}

$questionObj = new Question();
$questions = $questionObj->getAllByQuiz($quizId);

include '../partials/header.php';
?>

<div class="pt-24 pb-12 px-4 max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl p-8">
        <h1 class="text-3xl font-bold mb-2"><?= htmlspecialchars($quiz['titre']) ?></h1>
        <p class="text-gray-600 mb-8 border-b pb-4"><?= htmlspecialchars($quiz['description']) ?></p>

        <form action="../../actions/submit_quiz.php" method="POST">
            <input type="hidden" name="quiz_id" value="<?= $quizId ?>">
            <input type="hidden" name="csrf_token" value="<?= Security::generateCSRFToken() ?>">

            <?php foreach ($questions as $index => $q): ?>
                <div class="mb-10 p-6 bg-gray-50 rounded-xl border border-gray-100">
                    <p class="text-lg font-semibold mb-4">
                        <span class="text-indigo-600">Question <?= $index + 1 ?>:</span> 
                        <?= htmlspecialchars($q['question']) ?>
                    </p>
                    
                    <div class="space-y-3">
                        <?php for ($i = 1; $i <= 4; $i++): ?>
                            <label class="flex items-center p-4 bg-white border border-gray-200 rounded-lg cursor-pointer hover:border-indigo-500 hover:bg-indigo-50 transition">
                                <input type="radio" name="answer[<?= $q['id'] ?>]" value="<?= $i ?>" class="h-4 w-4 text-indigo-600" required>
                                <span class="ml-3 text-gray-700"><?= htmlspecialchars($q['option'.$i]) ?></span>
                            </label>
                        <?php endfor; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <button type="submit" class="w-full bg-green-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-green-700 transition shadow-lg">
                Terminer et envoyer mes réponses
            </button>
        </form>
    </div>
</div>

<?php include '../partials/footer.php'; ?>