<?php
// Export JSON du contenu de person pour l'exercice 16 (voir slide TP 44).
header("Content-Type: application/json; charset=UTF-8");

require_once "db.php";

$result = $mysqli->query(
    "SELECT id, nom, prenom, points FROM person ORDER BY id ASC"
);

$persons = [];
while ($person = $result->fetch_assoc()) {
    $person["id"] = (int) $person["id"];
    $person["points"] = (float) $person["points"];
    $persons[] = $person;
}

$result->free();
$mysqli->close();

echo json_encode($persons, JSON_UNESCAPED_UNICODE);
