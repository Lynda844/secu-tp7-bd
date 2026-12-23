<?php
/*
 * updatePerson.php : traitement de la modification.
 * Récupère les données POST de formUpdate.php, met à jour la ligne
 * dont l'id est donné, puis redirige vers index.php.
 */

// On n'accepte que les requêtes POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Récupération et nettoyage des champs du formulaire
$id     = $_POST["valId"]      ?? "";
$nom    = trim($_POST["valNom"]    ?? "");
$prenom = trim($_POST["valPrenom"] ?? "");
$points = $_POST["valPoints"]  ?? "";

// Validation des données reçues
if (!ctype_digit((string)$id) || $nom === "" || $prenom === "" || !is_numeric($points)) {
    exit("Données invalides. <a href='formUpdate.php'>Retour au formulaire</a>");
}
$id     = (int)$id;
$points = (float)$points;

// ---- Connexion au SGBD -
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli("localhost", "root", "", "db_persons", 3306);
if ($conn->connect_error) {
    exit("Connexion impossible : " . htmlspecialchars($conn->connect_error));
}

// Requête préparée de mise à jour de la ligne ayant cet id
$stmt = $conn->prepare("UPDATE person SET nom = ?, prenom = ?, points = ? WHERE id = ?");
$stmt->bind_param("ssdi", $nom, $prenom, $points, $id);   // i = integer

if (!$stmt->execute()) {
    exit("Erreur de mise à jour : " . htmlspecialchars($stmt->error));
}

// Fermeture du statement et de la connexion
$stmt->close();
$conn->close();

// Redirection vers la page d'accueil
header("Location: index.php");
exit;
