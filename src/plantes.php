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

function getPlantById($pdo, $id){
    $sql = "SELECT * FROM plante WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $plantes = $stmt->fetch();
    return $plantes;
}

function addPlant($pdo, $nom, $categorie, $prix, $stock, $seuil_alerte, $image_plant){
    $sql = "INSERT INTO plante (nom, categorie, prix, stock, seuil_alerte, image_plant)
    VALUES (:nom, :categorie, :prix, :stock, :seuil_alerte, :image_plant)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['nom' => $nom, 'categorie' => $categorie, 'prix' => $prix, 'stock' => $stock, 'seuil_alerte' => $seuil_alerte, 'image_plant' => $image_plant]);
}

function updatePlant($pdo, $id, $nom, $categorie, $prix, $stock, $seuil_alerte, $image_plant){
    $sql = "UPDATE plante SET nom = :nom, categorie = :categorie, prix = :prix, stock = :stock, seuil_alerte = :seuil_alerte,
     image_plant = :image_plant
     WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id,'nom' => $nom, 'categorie' => $categorie, 'prix' => $prix, 'stock' => $stock, 'seuil_alerte' => $seuil_alerte, 'image_plant' => $image_plant]);
}

function deletePlant($pdo, $id){
    try {
        $pdo->beginTransaction();

        $sql = "DELETE FROM fournir WHERE plante_id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $sql = "DELETE FROM plante WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $pdo->commit();

    } catch (PDOException $e) {
        $pdo->rollBack();
        throw $e;
    }
}