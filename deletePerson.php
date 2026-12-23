<?php
/*
 * deletePerson.php : traitement de la suppression.
 * Récupère l'id POST de formDelete.php, supprime la ligne correspondante,
 * puis redirige vers index.php.
 */

// On n'accepte que les requêtes POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Récupération et validation de l'id (entier positif uniquement)
$id = $_POST["valId"] ?? "";
if (!ctype_digit((string)$id)) {
    exit("Id invalide. <a href='formDelete.php'>Retour au formulaire</a>");
}
$id = (int)$id;

// ---- Connexion au SGBD (paramètres imposés par l'énoncé) ----
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli("localhost", "root", "", "db_persons", 3306);
if ($conn->connect_error) {
    exit("Connexion impossible : " . htmlspecialchars($conn->connect_error));
}

// Requête préparée de suppression
$stmt = $conn->prepare("DELETE FROM person WHERE id = ?");
$stmt->bind_param("i", $id);

if (!$stmt->execute()) {
    exit("Erreur de suppression : " . htmlspecialchars($stmt->error));
}

// Fermeture du statement et de la connexion
$stmt->close();
$conn->close();

// Redirection vers la page d'accueil
header("Location: index.php");
exit;
