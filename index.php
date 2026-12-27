<?php
session_start();
require_once 'config.php';
require_once 'src/plantes.php';
require_once 'src/categories.php';
$categories = getAllCategories($pdo);

$erreurs = [];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nom = trim($_POST['nom']);
    if(empty($nom)){
        $erreurs['nom'] = "Le nom de la plante est obligatoire.";
    }
    $prix = trim($_POST['prix']);
    if(!is_numeric($prix) || $prix <= 0){
        $erreurs['prix'] = "Le prix doit être supérieur à 0.";
    }
    $stock = trim($_POST['stock']);
    if(filter_var($stock, FILTER_VALIDATE_INT) === false || $stock < 0){
        $erreurs['stock'] = "Le stock doit être un entier supérieur ou égal à 0.";
    }
    $seuil_alerte = trim($_POST['seuil_alerte']);
    if(filter_var($seuil_alerte, FILTER_VALIDATE_INT) === false || $seuil_alerte <= 0){
        $erreurs['seuil_alerte'] = "Le seuil d'alerte doit être un entier supérieur à 0.";
    }

    $categorie = trim($_POST['categorie']);

    $categorieExiste = false;

    foreach($categories as $category){
        if($categorie == $category['id']){
            $categorieExiste = true;
        }
    }

    if(!$categorieExiste){
        $erreurs['categorie'] = "Veuillez sélectionner une catégorie valide.";
    }

    $image_plant = trim($_POST['image_plant']);
    if(!empty($image_plant) && filter_var($image_plant, FILTER_VALIDATE_URL) === false){
    $erreurs['image_plant'] = "Veuillez saisir une URL valide.";
    }
    if(empty($erreurs)){
    addPlant($pdo, $nom, $categorie, $prix, $stock, $seuil_alerte, $image_plant);
    header('Location: index.php');
    exit;
}

}



if(isset($_GET['recherche'])){
    $recherche = $_GET['recherche'];
}else {
    $recherche = '';
}

if(isset($_GET['categorie'])){
    $categorie = $_GET['categorie'];
}else{
    $categorie = '';
}

if(isset($_GET['tri'])){
    $tri = $_GET['tri'];
}else{
    $tri = '';
}

$plantes = searchPlantes($pdo, $recherche, $categorie, $tri);

$totalPlantes = count($plantes);

$totalStock = 0;
foreach($plantes as $plante){
    $totalStock += $plante['stock'];
}

$valeurStock = 0;
foreach($plantes as $plante){
    $valeurStock += $plante['stock'] * $plante['prix'];
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FloraDesk Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-amber-50 text-stone-800">

    <nav class="sticky top-0 z-10 bg-white/90 backdrop-blur border-b border-stone-200">
        <div class="max-w-6xl mx-auto flex items-center justify-between px-4 py-3">
            <a href="index.php" class="font-bold text-xl text-emerald-700">
                FloraDesk Admin
            </a>

            <ul class="flex gap-4 text-sm">
                <li><a href="#dashboard" class="hover:text-emerald-700">Dashboard</a></li>
                <li><a href="#inventaire" class="hover:text-emerald-700">Inventaire</a></li>
                <li><a href="commandes.php" class="hover:text-emerald-700">Commandes</a></li>
            </ul>
        </div>
    </nav>

    <header class="bg-green-600 text-white">
        <div class="max-w-6xl mx-auto px-4 pt-12 pb-20 text-center">
            <h1 class="text-4xl sm:text-5xl font-extrabold">
                Gestion de votre pépinière
            </h1>

            <p class="mt-3 text-emerald-100">
                Gérez vos plantes et suivez votre stock facilement.
            </p>
        </div>
    </header>

    <?php if (isset($_SESSION['message'])): ?>
    <div class="max-w-6xl mx-auto px-4 mt-6">
        <p class="bg-emerald-100 text-emerald-800 rounded-lg p-3">
            <?php echo htmlspecialchars($_SESSION['message']); ?>
        </p>
    </div>

    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

    <section id="dashboard" aria-labelledby="titre-kpi" class="max-w-6xl mx-auto px-4 mt-12">

        <h2 id="titre-kpi" class="sr-only">Tableau de bord</h2>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-center">

            <div class="bg-white rounded-2xl shadow-lg p-5">
                <p id="kpi-references" class="text-4xl font-extrabold text-emerald-700">
                    <?php echo $totalPlantes; ?>
                </p>
                <p class="text-sm text-stone-500">Références</p>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-5">
                <p id="kpi-quantite" class="text-4xl font-extrabold text-emerald-700">
                    <?php
                        echo $totalStock;
                    ?>
                </p>
                <p class="text-sm text-stone-500">Unités en stock</p>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-5">
                <p id="kpi-valeur" class="text-4xl font-extrabold text-emerald-700">
                    <?php
                        echo $valeurStock . " DH";
                    ?>
                </p>
                <p class="text-sm text-stone-500">Valeur de l'inventaire</p>
            </div>
        </div>
    </section>

            <div class="bg-white rounded-2xl shadow-lg p-5">
                <p id="kpi-quantite" class="text-4xl font-extrabold text-emerald-700">
                    <?php echo $totalStock; ?>
                </p>
                <p class="text-sm text-stone-500">Unités en stock</p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-5">
                <p id="kpi-valeur" class="text-4xl font-extrabold text-emerald-700">
                    <?php echo $valeurStock . " DH"; ?>
                </p>
                <p class="text-sm text-stone-500">Valeur de l'inventaire</p>
            </div>

        </div>
    </section>

    <main class="max-w-6xl mx-auto px-4 py-8">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

            <aside class="lg:col-span-1 lg:col-start-3 lg:row-start-1 lg:sticky lg:top-20 lg:self-start">
                <section id="formulaire" aria-labelledby="titre-form"
                    class="bg-emerald-800 text-white rounded-2xl shadow p-5 lg:max-h-[calc(100vh-6rem)] lg:overflow-y-auto">

                    <h2 id="titre-form" class="text-xl font-bold mb-4">
                        Ajouter une plante
                    </h2>

                    <form id="plant-form" method="POST" class="space-y-3">

                        <div>
                            <label for="nom" class="block text-sm mb-1">Nom</label>
                            <input id="nom" name="nom" type="text"
                                class="w-full rounded-lg p-2 text-stone-800">
                            <?php if(isset($erreurs['nom'])): ?>
                                <p class="text-red-300 text-sm">
                                   <?php echo htmlspecialchars($erreurs['nom']); ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div>
                            <label for="categorie" class="block text-sm mb-1">Catégorie</label>
                            <select id="categorie" name="categorie"
                                class="w-full rounded-lg p-2 text-stone-800">
                                <option value="">Choisir...</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>">
                                        <?php echo htmlspecialchars($cat['nom']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if(isset($erreurs['categorie'])): ?>
                                <p class="text-red-300 text-sm">
                                   <?php echo htmlspecialchars($erreurs['categorie']); ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div>
                            <label for="prix" class="block text-sm mb-1">Prix (DH)</label>
                            <input id="prix" name="prix" type="number" step="0.01"
                                class="w-full rounded-lg p-2 text-stone-800">
                                <?php if(isset($erreurs['prix'])): ?>
                                <p class="text-red-300 text-sm">
                                   <?php echo htmlspecialchars($erreurs['prix']); ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div>
                            <label for="stock" class="block text-sm mb-1">Stock</label>
                            <input id="stock" name="stock" type="number"
                                class="w-full rounded-lg p-2 text-stone-800">
                            <?php if(isset($erreurs['stock'])): ?>
                                <p class="text-red-300 text-sm">
                                   <?php echo htmlspecialchars($erreurs['stock']); ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div>
                            <label for="seuil_alerte" class="block text-sm mb-1">Seuil d'alerte</label>
                            <input id="seuil_alerte" name="seuil_alerte" type="number"
                                class="w-full rounded-lg p-2 text-stone-800">
                            <?php if(isset($erreurs['seuil_alerte'])): ?>
                                <p class="text-red-300 text-sm">
                                   <?php echo htmlspecialchars($erreurs['seuil_alerte']); ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <div>
                            <label for="image_plant" class="block text-sm mb-1">Image (URL optionnelle)</label>
                            <input id="image_plant" name="image_plant" type="text"
                                class="w-full rounded-lg p-2 text-stone-800">
                            <?php if(isset($erreurs['image_plant'])): ?>
                                <p class="text-red-300 text-sm">
                                   <?php echo htmlspecialchars($erreurs['image_plant']); ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <button type="submit"
                            class="w-full bg-amber-400 text-emerald-950 font-bold rounded-lg py-2 hover:bg-amber-300">
                            Enregistrer
                        </button>

                    </form>
                </section>
            </aside>

            <section id="inventaire" class="lg:col-span-2 lg:col-start-1 lg:row-start-1 bg-white rounded-2xl shadow p-5">

                <h2 class="text-xl font-bold mb-4">
                    Inventaire des plantes
                </h2>

                <form method="GET" action="index.php">

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4">

                        <div>
                            <label for="recherche" class="sr-only">Recherche</label>
                            <input id="recherche" type="search" placeholder="Rechercher..."
                                name="recherche"
                                value="<?php echo htmlspecialchars($recherche); ?>"
                                class="w-full border border-stone-300 rounded-lg p-2">
                        </div>

                        <div>
                            <label for="filtre-categorie" class="sr-only">Catégorie</label>
                            <select id="filtre-categorie" name="categorie"
                                class="w-full border border-stone-300 rounded-lg p-2">

                                <option value="" <?php echo ($categorie === '') ? 'selected' : ''; ?>>
                                    Toutes les catégories
                                </option>

                                <option value="Plante d'intérieur" <?php echo ($categorie === "Plante d'intérieur") ? "selected" : ""; ?>>
                                    Plante d'intérieur
                                </option>

                                <option value="Aromatique" <?php echo ($categorie === "Aromatique") ? "selected" : ""; ?>>
                                    Aromatique
                                </option>

                                <option value="Arbre fruitier" <?php echo ($categorie === "Arbre fruitier") ? "selected" : ""; ?>>
                                    Arbre fruitier
                                </option>

                                <option value="Succulente" <?php echo ($categorie === "Succulente") ? "selected" : ""; ?>>
                                    Succulente
                                </option>

                            </select>
                        </div>

                        <div>
                            <label for="tri" class="sr-only">Trier par</label>
                            <select id="tri" name="tri"
                                class="w-full border border-stone-300 rounded-lg p-2">

                                <option value="">Aucun tri</option>
                                <option value="nom-asc" <?php echo ($tri === 'nom-asc') ? 'selected' : ''; ?>>
                                    Nom (A-Z)
                                </option>
                                <option value="nom-desc" <?php echo ($tri === 'nom-desc') ? 'selected' : ''; ?>>
                                    Nom (Z-A)
                                </option>
                                <option value="prix-asc" <?php echo ($tri === 'prix-asc') ? 'selected' : ''; ?>>
                                    Prix croissant
                                </option>
                                <option value="prix-desc" <?php echo ($tri === 'prix-desc') ? 'selected' : ''; ?>>
                                    Prix décroissant
                                </option>
                                <option value="quantite" <?php echo ($tri === 'quantite') ? 'selected' : ''; ?>>
                                    Quantité
                                </option>

                            </select>
                        </div>

                    </div>

                    <button type="submit"
                        class="bg-emerald-700 text-white px-4 py-2 rounded-lg hover:bg-emerald-800">
                        Rechercher
                    </button>

                </form>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">

                    <?php
                    foreach ($plantes as $plante) {

                        echo '<article class="border border-stone-200 rounded-xl p-4 shadow-sm bg-white">';

                        echo '<img src="' . htmlspecialchars($plante['image_plant']) . '" class="w-full h-44 object-cover rounded-xl mb-3">';

                        echo '<h3 class="font-bold text-lg">';
                        echo htmlspecialchars($plante['nom']);
                        echo '</h3>';

                        echo '<p class="text-sm text-stone-500 mt-2">';
                        echo htmlspecialchars($plante['categorie_nom']);
                        echo '</p>';

                        echo '<div class="flex justify-between mt-4 text-sm">';

                        echo '<p>Prix : <strong>';
                        echo number_format((float) $plante['prix'], 2);
                        echo ' DH</strong></p>';

                        echo '<p>Stock : <strong>';
                        echo (int) $plante['stock'];
                        echo '</strong></p>';

                        echo '</div>';

                        if($plante['stock'] <= $plante['seuil_alerte']){
                            echo '<span class="bg-red-100 text-red-700 text-xs font-bold px-3 py-1 rounded-full">';
                            echo 'Stock critique';
                            echo '</span>';
                        }

                        echo '<a href="modifier.php?id=' . $plante['id'] . '" class="text-blue-600 hover:underline">Modifier</a>';

                        echo '<form action="supprimer.php" method="POST"
                               onsubmit="return confirm(\'Voulez-vous vraiment supprimer cette plante ?\')">';

                        echo '<input type="hidden" name="id" value="' . (int) $plante['id'] . '">';

                        echo '<button type="submit" class="text-red-600 hover:underline ml-3">';
                        echo 'Supprimer';
                        echo '</button>';

                        echo '</form>';

                        echo '</article>';
                    }
                    ?>

                </div>

            </section>

        </div>

    </main>

    <footer class="border-t border-stone-200 text-center text-stone-500 text-sm p-6">
        FloraDesk Admin — YouCode 2026
    </footer>

</body>
</html>
