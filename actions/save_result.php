<script>
document.getElementById('quiz-form').addEventListener('submit', function(e) {
    e.preventDefault(); // Empêche le rechargement de la page

    // Récupération des données du formulaire
    const formData = new FormData(this);
    
    // Envoi de la requête AJAX vers le script de traitement
    fetch('../../actions/save_result.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json()) // On attend une réponse au format JSON
    .then(data => {
        if (data.success) {
            // Redirection vers la page de résultats ou affichage d'un message
            window.location.href = 'result_view.php?id=' + data.result_id;
        } else {
            alert('Erreur : ' + data.message);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Une erreur est survenue lors de l\'envoi.');
    });
});
</script>

<?php include '../partials/footer.php'; ?>