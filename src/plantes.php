<?php

function getAllPlantes($pdo){
    $sql = "SELECT p.id, p.nom, p.prix, p.stock, p.seuil_alerte, p.image_plant,
       c.nom AS categorie_nom
       FROM plante p
       INNER JOIN categorie c ON p.categorie = c.id
       ORDER BY p.nom ASC;";
    $stmt = $pdo->query($sql);
    $plantes = $stmt->fetchAll();
    return $plantes;
}

function searchPlantes($pdo, $recherche, $categorie, $tri){
    $orderBy = "p.nom ASC";
    switch($tri){
        case "nom-asc":
            $orderBy = "p.nom ASC";
            break;
        case "nom-desc":
            $orderBy = "p.nom DESC";
            break;
        case "prix-asc":
            $orderBy = "p.prix ASC";
            break;
        case "prix-desc":
            $orderBy = "p.prix DESC";
            break;
        case "quantite":
            $orderBy = "p.stock ASC";
            break;
    }
    $sql = "SELECT p.id, p.nom, p.prix, p.stock, p.seuil_alerte, p.image_plant,
       c.nom AS categorie_nom
       FROM plante p
       INNER JOIN categorie c ON p.categorie = c.id
       WHERE p.nom LIKE :recherche AND (:categorie = '' OR c.nom = :categorie)
       ORDER BY $orderBy";
    $stmt =$pdo->prepare($sql);
    $stmt->execute(['recherche'=> "%$recherche%", 'categorie'=>$categorie]);
    $plantes = $stmt->fetchAll();
    return $plantes;
}

function getAllCategories($pdo){
    $sql = "SELECT c.id, c.nom FROM categorie c ORDER BY c.nom ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $categories = $stmt->fetchAll();
    return $categories;
}