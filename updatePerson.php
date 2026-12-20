<?php
// Mise à jour demandée par l'exercice 14 (voir slide TP 37).
require_once "db.php";

$valId = filter_input(INPUT_POST, "valId", FILTER_VALIDATE_INT);
$valNom = trim($_POST["valNom"] ?? "");
$valPrenom = trim($_POST["valPrenom"] ?? "");
$valPoints = $_POST["valPoints"] ?? null;

// Validation des données reçues avant la modification.
if (!$valId || $valNom === "" || $valPrenom === "" || !is_numeric($valPoints)) {
    header("Location: formUpdate.php");
    exit;
}

// Requête préparée pour modifier la ligne correspondant à l'identifiant.
$statement = $mysqli->prepare(
    "UPDATE person SET nom = ?, prenom = ?, points = ? WHERE id = ?"
);
$statement->bind_param("ssdi", $valNom, $valPrenom, $valPoints, $valId);
$statement->execute();
$statement->close();
$mysqli->close();

// Redirection vers l'accueil après modification.
header("Location: index.html");
exit;
