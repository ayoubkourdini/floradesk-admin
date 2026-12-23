<?php

function getAllPlantes($pdo){
    $sql = "SELECT p.id, p.nom, p.prix, p.stock, p.seuil_alerte,
       c.nom AS categorie_nom
       FROM plante p
       INNER JOIN categorie c ON p.categorie = c.id
       ORDER BY p.nom ASC;";
    $stmt = $pdo->query($sql);
    $plantes = $stmt->fetchAll();
    return $plantes;
}
