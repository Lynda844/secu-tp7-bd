<?php
/*
 * addPerson.php : traitement de l'ajout.
 * Récupère les données POST de formAdd.php, les insère dans person,
 * puis redirige vers index.php.
 */

// On n'accepte que les requêtes POST (sinon retour à l'accueil)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Récupération et nettoyage des champs du formulaire
$nom    = trim($_POST["valNom"]    ?? "");
$prenom = trim($_POST["valPrenom"] ?? "");
$points = $_POST["valPoints"] ?? "";

// Validation : champs non vides et points numériques
if ($nom === "" || $prenom === "" || !is_numeric($points)) {
    exit("Données invalides. <a href='formAdd.php'>Retour au formulaire</a>");
}
$points = (float)$points;

// ---- Connexion au SGBD (paramètres imposés par l'énoncé) ----
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli("localhost", "root", "", "db_persons", 3306);
if ($conn->connect_error) {
    exit("Connexion impossible : " . htmlspecialchars($conn->connect_error));
}

// Requête préparée (protège contre les injections SQL).
// L'id est calculé (max + 1) car la colonne id n'est pas AUTO_INCREMENT dans l'exo 6.
$sql = "INSERT INTO person (id, nom, prenom, points)
        SELECT IFNULL(MAX(id), 0) + 1, ?, ?, ? FROM person";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssd", $nom, $prenom, $points);   // s = string, d = double

if (!$stmt->execute()) {
    exit("Erreur d'insertion : " . htmlspecialchars($stmt->error));
}

// Fermeture du statement et de la connexion
$stmt->close();
$conn->close();

// Redirection vers la page d'accueil
header("Location: index.php");
exit;
