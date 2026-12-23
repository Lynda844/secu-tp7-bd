<?php
/*
 * formDelete.php : formulaire de suppression d'une personne (par son id).
 * Envoie l'id en POST vers deletePerson.php.
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1 class="titre">Supprimer une personne</h1>

    <!-- Formulaire : action et méthode imposées par l'énoncé -->
    <form class="formulaire" action="deletePerson.php" method="POST">
        <label for="form_id">Id :</label>
        <input type="number" name="valId" id="form_id" min="1" required>

        <div class="boutons">
            <!-- Annuler : retour à l'accueil sans rien supprimer -->
            <a class="btn btn-annuler" href="index.php">Annuler</a>
            <button class="btn btn-supprimer" type="submit">Supprimer</button>
        </div>
    </form>
</div>
</body>
</html>
