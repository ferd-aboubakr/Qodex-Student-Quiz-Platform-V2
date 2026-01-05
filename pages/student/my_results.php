<?php
require_once '../../config/database.php';
require_once '../../classes/Database.php';
require_once '../../classes/Security.php';
require_once '../../classes/Result.php';

Security::requireStudent();
$userId = $_SESSION['user_id'];

$resultObj = new Result();
$results = $resultObj->getMyResults($userId);

include '../partials/header.php';
?>
<div class="pt-24 pb-12 px-4 max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold">Mes Résultats</h1>
        <i class="fas fa-trophy text-yellow-500 text-4xl"></i>
    </div>

    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4 font-semibold text-gray-700">Quiz</th>
                    <th class="px-6 py-4 font-semibold text-gray-700 text-center">Score</th>
                    <th class="px-6 py-4 font-semibold text-gray-700 text-center">Pourcentage</th>
                    <th class="px-6 py-4 font-semibold text-gray-700">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($results as $res): 
                    $pct = ($res['score'] / $res['total_questions']) * 100;
                    $color = $pct >= 70 ? 'text-green-600' : ($pct >= 40 ? 'text-orange-500' : 'text-red-600');
                ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="font-medium"><?= htmlspecialchars($res['quiz_titre']) ?></div>
                            <div class="text-xs text-gray-400"><?= htmlspecialchars($res['categorie_nom']) ?></div>
                        </td>
                        <td class="px-6 py-4 text-center font-bold">
                            <?= $res['score'] ?> / <?= $res['total_questions'] ?>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-bold <?= $color ?>"><?= round($pct, 1) ?>%</span>
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-sm">
                            <?= date('d/m/Y H:i', strtotime($res['created_at'])) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../partials/footer.php'; ?>