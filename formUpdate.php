<?php
/*
 * formUpdate.php : formulaire de modification d'une personne.
 * Envoie les données en POST vers updatePerson.php.
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1 class="titre">Modifier une personne</h1>

    <!-- Formulaire : action et méthode imposées par l'énoncé -->
    <form class="formulaire" action="updatePerson.php" method="POST">
        <label for="form_id">Id :</label>
        <input type="number" name="valId" id="form_id" min="1" required>

        <label for="form_nom">Nom :</label>
        <input type="text" name="valNom" id="form_nom" maxlength="20" required>

        <label for="form_prenom">Prénom :</label>
        <input type="text" name="valPrenom" id="form_prenom" maxlength="20" required>

        <label for="form_points">Points :</label>
        <input type="number" step="any" name="valPoints" id="form_points" required>

        <div class="boutons">
            <!-- Annuler : retour à l'accueil sans rien modifier -->
            <a class="btn btn-annuler" href="index.php">Annuler</a>
            <button class="btn btn-modifier" type="submit">Modifier</button>
        </div>
    </form>
</div>
</body>
</html>
