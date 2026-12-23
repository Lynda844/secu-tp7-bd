<?php
/*
 * index.php : page d'accueil de la mini-application.
 * Affiche le contenu de la table person sous forme de tableau HTML,
 * le nombre de lignes, le total des points et les boutons d'action.
 */

// ---- Paramètres de connexion au SGBD (imposés par l'énoncé) ----
$host = "localhost";
$port = 3306;
$user = "root";
$pass = "";
$base = "db_persons";

// Connexion à MySQL (on désactive la levée d'exceptions pour gérer l'erreur nous-mêmes)
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli($host, $user, $pass, $base, $port);
$erreur = "";
$personnes = [];

if ($conn->connect_error) {
    // Échec de connexion : on prépare un message pour l'utilisateur
    $erreur = "Connexion impossible : " . $conn->connect_error;
} else {
    // Lecture de toutes les lignes de la table, triées par id
    $resultat = $conn->query("SELECT id, nom, prenom, points FROM person ORDER BY id");
    if ($resultat) {
        while ($ligne = $resultat->fetch_assoc()) {
            $personnes[] = $ligne;      // on stocke chaque ligne dans un tableau PHP
        }
        $resultat->free();
    } else {
        $erreur = "Erreur de requête : " . $conn->error;
    }
    $conn->close();                     // fermeture de la connexion
}

// Calcul du nombre de lignes et du total des points
$nbLignes = count($personnes);
$total = 0;
foreach ($personnes as $p) {
    $total += $p["points"];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1 class="titre">Gestion des personnes</h1>

    <?php if ($erreur !== ""): ?>
        <!-- Affichage d'une éventuelle erreur de connexion / requête -->
        <p class="message"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <table id="table_persons">
        <thead>
            <tr>
                <th class="col-id">N°</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th class="col-points">Points</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($personnes as $p): ?>
                <!-- Une ligne HTML par ligne de la table person -->
                <tr>
                    <td class="col-id"><?= (int)$p["id"] ?></td>
                    <td><?= htmlspecialchars($p["nom"]) ?></td>
                    <td><?= htmlspecialchars($p["prenom"]) ?></td>
                    <td class="col-points"><?= htmlspecialchars((string)$p["points"]) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Pied : nombre de lignes et total des points -->
    <div class="pied">
        <span><?= $nbLignes ?> ligne(s)</span>
        <span>Total point(s)= <?= $total ?></span>
    </div>

    <!-- Boutons de navigation vers les autres pages -->
    <div class="boutons">
        <a class="btn btn-console"   href="dataJson.php">Console Tableau</a>
        <a class="btn btn-supprimer" href="formDelete.php">Supprimer</a>
        <a class="btn btn-modifier"  href="formUpdate.php">Modifier</a>
        <a class="btn btn-ajouter"   href="formAdd.php">Ajouter</a>
    </div>
</div>
</body>
</html>
