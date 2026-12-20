<?php
// Suppression demandée par l'exercice 15 (voir slide TP 41).
require_once "db.php";

$valId = filter_input(INPUT_POST, "valId", FILTER_VALIDATE_INT);

// L'identifiant doit être un entier positif.
if (!$valId) {
    header("Location: formDelete.php");
    exit;
}

// Requête préparée pour supprimer la personne correspondant à l'identifiant.
$statement = $mysqli->prepare("DELETE FROM person WHERE id = ?");
$statement->bind_param("i", $valId);
$statement->execute();
$statement->close();
$mysqli->close();

// Redirection vers l'accueil après suppression.
header("Location: index.html");
exit;
