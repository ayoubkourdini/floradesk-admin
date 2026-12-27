<?php

function getAllCommandes($pdo){
    $sql = "SELECT
        c.id,
        c.date_commande,
        cl.nom AS client_nom,
        c.status,
        COALESCE(SUM(lc.quantite * lc.prix_unitaire), 0) AS total
        FROM commande c
        INNER JOIN client cl ON c.client_id = cl.id
        LEFT JOIN ligne_commande lc ON c.id = lc.commande_id
        GROUP BY c.id, cl.nom
        ORDER BY c.date_commande DESC";

    $stmt = $pdo->query($sql);
    $commandes = $stmt->fetchAll();

    return $commandes;
}