<?php
// Insertion demandée par l'exercice 13 (voir slide TP 33).
require_once "db.php";

$valNom = trim($_POST["valNom"] ?? "");
$valPrenom = trim($_POST["valPrenom"] ?? "");
$valPoints = $_POST["valPoints"] ?? null;

// Validation simple des valeurs reçues du formulaire.
if ($valNom === "" || $valPrenom === "" || !is_numeric($valPoints)) {
    header("Location: formAdd.php");
    exit;
}

// Requête préparée pour insérer une personne dans la table person.
$statement = $mysqli->prepare(
    "INSERT INTO person (nom, prenom, points) VALUES (?, ?, ?)"
);
$statement->bind_param("ssd", $valNom, $valPrenom, $valPoints);
$statement->execute();
$statement->close();
$mysqli->close();

// Redirection vers l'accueil après insertion.
header("Location: index.html");
exit;
