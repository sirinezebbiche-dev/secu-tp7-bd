<!DOCTYPE html>
<!-- Formulaire de mise à jour de l'exercice 14 (voir slide TP 36). -->
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une personne</title>
</head>
<body>
    <main class="container">
        <h1>Modifier une personne</h1>

        <!-- Envoi des données vers updatePerson.php en POST. -->
        <form action="updatePerson.php" method="POST" class="person-form">
            <div class="form-group">
                <label for="form_id">Id :</label>
                <input type="number" name="valId" id="form_id" min="1" required>
            </div>

            <div class="form-group">
                <label for="form_nom">Nom :</label>
                <input type="text" name="valNom" id="form_nom" maxlength="20" required>
            </div>

            <div class="form-group">
                <label for="form_prenom">Prénom :</label>
                <input type="text" name="valPrenom" id="form_prenom" maxlength="20" required>
            </div>

            <div class="form-group">
                <label for="form_points">Points :</label>
                <input type="number" name="valPoints" id="form_points" step="0.01" required>
            </div>

            <button type="submit" class="button update-button">Modifier</button>
            <a href="index.html" class="button table-button">Retour</a>
        </form>
    </main>
</body>
</html>
