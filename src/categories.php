<?php
function getAllCategories($pdo){
    $sql = "SELECT c.id, c.nom FROM categorie c ORDER BY c.nom ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $categories = $stmt->fetchAll();
    return $categories;
}