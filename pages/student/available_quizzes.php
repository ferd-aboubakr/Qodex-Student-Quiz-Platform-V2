<?php
require_once '../../config/database.php';
require_once '../../classes/Database.php';
require_once '../../classes/Security.php';
require_once '../../classes/Quiz.php';

Security::requireStudent();

$db = Database::getInstance();
// On récupère uniquement les quiz actifs
$sql = "SELECT q.*, u.nom as teacher_name, c.nom as cat_name, 
        (SELECT COUNT(*) FROM questions WHERE quiz_id = q.id) as q_count
        FROM quiz q 
        JOIN users u ON q.enseignant_id = u.id 
        JOIN categories c ON q.categorie_id = c.id
        WHERE q.is_active = 1 
        HAVING q_count > 0";
$quizzes = $db->query($sql)->fetchAll();

include '../partials/header.php';
?>
<div class="pt-24 pb-12 px-4 max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Quiz Disponibles</h1>
        <p class="text-gray-600">Choisissez un sujet et commencez l'évaluation.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($quizzes as $quiz): ?>
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition border border-gray-100">
                <div class="p-6">
                    <span class="px-2 py-1 bg-indigo-100 text-indigo-700 text-xs font-bold rounded-full uppercase">
                        <?= htmlspecialchars($quiz['cat_name']) ?>
                    </span>
                    <h3 class="text-xl font-bold mt-3 mb-2"><?= htmlspecialchars($quiz['titre']) ?></h3>
                    <p class="text-gray-600 text-sm mb-4"><?= htmlspecialchars(substr($quiz['description'], 0, 100)) ?>...</p>
                    
                    <div class="flex items-center text-sm text-gray-500 mb-6">
                        <i class="fas fa-chalkboard-teacher mr-2"></i> Par <?= htmlspecialchars($quiz['teacher_name']) ?>
                        <span class="mx-2">•</span>
                        <i class="fas fa-list-ul mr-2"></i> <?= $quiz['q_count'] ?> Questions
                    </div>

                    <button onclick="startQuiz(<?= $quiz['id'] ?>)" class="w-full bg-indigo-600 text-white py-2 rounded-lg font-semibold hover:bg-indigo-700 transition">
                        Démarrer le quiz
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div id="quizModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-3xl max-h-[90vh] overflow-y-auto rounded-2xl shadow-2xl p-8 relative">
        <button onclick="closeQuiz()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
        <div id="quizContent">
            </div>
    </div>
</div>

<script>
function startQuiz(id) {
    document.getElementById('quizModal').classList.remove('hidden');
    document.getElementById('quizContent').innerHTML = '<div class="text-center py-10"><i class="fas fa-spinner fa-spin text-4xl text-indigo-600"></i><p class="mt-4">Chargement des questions...</p></div>';
    
    // Simulé ici, vous devriez créer un fichier take_quiz_ajax.php pour renvoyer le HTML des questions
    fetch(`take_quiz_ajax.php?id=${id}`)
        .then(response => response.text())
        .then(html => {
            document.getElementById('quizContent').innerHTML = html;
        });
}

function closeQuiz() {
    if(confirm("Quitter le quiz ? Votre progression sera perdue.")) {
        document.getElementById('quizModal').classList.add('hidden');
    }
}
</script>
<script>
function startQuiz(quizId) {
    if(confirm('Souhaitez-vous commencer ce quiz maintenant ?')) {
        window.location.href = 'take_quiz.php?id=' + quizId;
    }
}
</script>
<?php include '../partials/footer.php'; ?>