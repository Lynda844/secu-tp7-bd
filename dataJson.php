<?php
/*
 * dataJson.php : expose le contenu de la table person au format JSON.
 *  - dataJson.php          : page lisible (JSON + console.table + bouton Retour)
 *  - dataJson.php?raw=1    : JSON brut (pour une utilisation en API)
 */

// ---- Connexion au SGBD (paramètres imposés par l'énoncé) ----
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli("localhost", "root", "", "db_persons", 3306);
if ($conn->connect_error) {
    http_response_code(500);
    exit(json_encode(["erreur" => $conn->connect_error]));
}

// Lecture de toutes les personnes
$personnes = [];
$resultat = $conn->query("SELECT id, nom, prenom, points FROM person ORDER BY id");
while ($ligne = $resultat->fetch_assoc()) {
    // Conversion des types pour obtenir de vrais nombres en JSON
    $personnes[] = [
        "id"     => (int)$ligne["id"],
        "nom"    => $ligne["nom"],
        "prenom" => $ligne["prenom"],
        "points" => (float)$ligne["points"]
    ];
}
$conn->close();

// Encodage JSON (accents conservés, mise en forme lisible)
$json = json_encode($personnes, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

// Mode brut : on renvoie uniquement le JSON
if (isset($_GET["raw"])) {
    header("Content-Type: application/json; charset=utf-8");
    echo $json;
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1 class="titre">Données JSON (voir aussi la console du navigateur)</h1>

    <!-- Affichage du JSON dans la page -->
    <pre id="json_output"><?= htmlspecialchars($json) ?></pre>

    <div class="boutons">
        <!-- Retour à l'accueil -->
        <a class="btn btn-retour" href="index.php">Retour</a>
    </div>
</div>

<script>
    // Affiche le tableau de personnes dans la console du navigateur (F12)
    const personnes = <?= $json ?>;
    console.table(personnes);
</script>
</body>
</html>
