<?php
require_once '../../config/database.php';
require_once '../../classes/Database.php';
require_once '../../classes/Security.php';
require_once '../../classes/Result.php';
require_once '../../classes/Quiz.php';

Security::requireStudent();

$userId = $_SESSION['user_id'];
$userName = $_SESSION['user_nom'];
$currentPage = 'dashboard';

$resultObj = new Result();
$quizObj = new Quiz();

$stats = $resultObj->getMyStats($userId);
$recentResults = array_slice($resultObj->getMyResults($userId), 0, 3);
?>

<?php include '../partials/header.php'; ?>
<nav class="bg-white shadow-lg fixed w-full z-50">
    <div class="max-w-7xl mx-auto px-4 flex justify-between h-16 items-center">
        <div class="flex items-center">
            <i class="fas fa-graduation-cap text-3xl text-indigo-600"></i>
            <span class="ml-2 text-2xl font-bold">Qodex</span>
            <span class="ml-3 px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Étudiant</span>
        </div>
        <div class="flex items-center space-x-4">
            <a href="available_quizzes.php" class="text-gray-600 hover:text-indigo-600">Quizz disponibles</a>
            <a href="my_results.php" class="text-gray-600 hover:text-indigo-600">Mes scores</a>
            <a href="../auth/logout.php?token=<?= Security::generateCSRFToken() ?>" class="text-red-500"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </div>
</nav>

<div class="pt-24 pb-12 px-4 max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Bonjour, <?= htmlspecialchars($userName) ?> 👋</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-indigo-500">
            <div class="text-gray-500 text-sm font-medium uppercase">Quiz Terminés</div>
            <div class="text-3xl font-bold"><?= $stats['total_quiz'] ?? 0 ?></div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-green-500">
            <div class="text-gray-500 text-sm font-medium uppercase">Moyenne Générale</div>
            <div class="text-3xl font-bold"><?= round($stats['moyenne'] ?? 0, 1) ?>%</div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-purple-500">
            <div class="text-gray-500 text-sm font-medium uppercase">Meilleur Score</div>
            <div class="text-3xl font-bold"><?= round($stats['meilleur_score'] ?? 0, 1) ?>%</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-bold mb-4">Dernières tentatives</h2>
            <?php if (empty($recentResults)): ?>
                <p class="text-gray-500">Aucun quiz effectué pour le moment.</p>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($recentResults as $res): ?>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                            <div>
                                <div class="font-semibold"><?= htmlspecialchars($res['quiz_titre']) ?></div>
                                <div class="text-xs text-gray-500"><?= date('d/m/Y', strtotime($res['created_at'])) ?></div>
                            </div>
                            <div class="font-bold text-indigo-600"><?= $res['score'] ?>/<?= $res['total_questions'] ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="bg-gradient-to-br from-indigo-600 to-purple-700 rounded-xl shadow-lg p-8 text-white flex flex-col justify-center items-center text-center">
            <h2 class="text-2xl font-bold mb-4">Prêt pour un nouveau défi ?</h2>
            <p class="mb-6 opacity-90">Testez vos connaissances et améliorez votre score moyen dès maintenant.</p>
            <a href="available_quizzes.php" class="bg-white text-indigo-600 px-8 py-3 rounded-full font-bold hover:bg-gray-100 transition shadow-lg">
                Voir les Quiz
            </a>
        </div>
    </div>
</div>
<?php include '../partials/footer.php'; ?>