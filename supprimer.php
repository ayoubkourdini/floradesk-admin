<?php
session_start();

require_once 'config.php';
require_once 'src/plantes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = $_POST['id'] ?? '';

if (filter_var($id, FILTER_VALIDATE_INT) === false) {
    $_SESSION['message'] = "ID invalide.";
    header('Location: index.php');
    exit;
}

try {
    deletePlant($pdo, $id);
    $_SESSION['message'] = "La plante a été supprimée avec succès.";
} catch (PDOException $e) {
    $_SESSION['message'] = "Impossible de supprimer cette plante : elle a déjà été commandée.";
}

header('Location: index.php');
exit;