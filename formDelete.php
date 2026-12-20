<!DOCTYPE html>
<!-- Formulaire de suppression de l'exercice 15 (voir slide TP 40). -->
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer une personne</title>
</head>
<body>
    <main class="container">
        <h1>Supprimer une personne</h1>

        <!-- Envoi de l'identifiant vers deletePerson.php en POST. -->
        <form action="deletePerson.php" method="POST" class="person-form">
            <div class="form-group">
                <label for="form_id">Id :</label>
                <input type="number" name="valId" id="form_id" min="1" required>
            </div>

            <button type="submit" class="button delete-button">Supprimer</button>
            <a href="index.html" class="button table-button">Retour</a>
        </form>
    </main>
</body>
</html>
