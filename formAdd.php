<?php
/*
 * formAdd.php : formulaire d'ajout d'une personne.
 * Envoie les données en POST vers addPerson.php.
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1 class="titre">Ajouter une personne</h1>

    <!-- Formulaire : action et méthode imposées par l'énoncé -->
    <form class="formulaire" action="addPerson.php" method="POST">
        <label for="form_nom">Nom :</label>
        <input type="text" name="valNom" id="form_nom" maxlength="20" required>

        <label for="form_prenom">Prénom :</label>
        <input type="text" name="valPrenom" id="form_prenom" maxlength="20" required>

        <label for="form_points">Points :</label>
        <input type="number" step="any" name="valPoints" id="form_points" required>

        <div class="boutons">
            <!-- Annuler : retour à l'accueil sans rien enregistrer -->
            <a class="btn btn-annuler" href="index.php">Annuler</a>
            <button class="btn btn-ajouter" type="submit">Ajouter</button>
        </div>
    </form>
</div>
</body>
</html>
