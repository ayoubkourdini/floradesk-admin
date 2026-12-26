
<?php

require_once 'config.php';
require_once 'src/plantes.php';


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

    <section aria-labelledby="titre-kpi" class="max-w-6xl mx-auto px-4 mt-12">

        <h2 id="titre-kpi" class="sr-only">Tableau de bord</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-center">
            <div class="bg-white rounded-2xl shadow-lg p-5">
                <p id="kpi-references" class="text-4xl font-extrabold text-emerald-700">
                    <?php
                        echo $totalPlantes;
                    ?>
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

    <main class="max-w-6xl mx-auto px-4 py-8">

        <section id="inventaire" class="bg-white rounded-2xl shadow p-5">

            <h2 class="text-xl font-bold mb-4">
                Inventaire des plantes
            </h2>
            <form method="GET" action="index.php">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4 md:sticky md:top-20">
                    <div>
                        <label for="recherche" class="sr-only">Recherche</label>
                        <input id="recherche" type="search" placeholder="Rechercher..." name="recherche" value= "<?php echo htmlspecialchars($recherche);?>"
                            class="w-full border border-stone-300 rounded-lg p-2">
                    </div>
                    <div>
                        <label for="filtre-categorie" class="sr-only">Catégorie</label>
                        <select id="filtre-categorie" name="categorie" class="w-full border border-stone-300 rounded-lg p-2">
                            <option value="" <?php echo ($categorie === '') ? 'selected' : ''; ?>>Toutes les catégories</option>
                            <option value="Plante d'intérieur" <?php echo($categorie === "Plante d'intérieur") ? "selected" : "" ?>>Plante d'intérieur</option>
                            <option value="Aromatique" <?php echo($categorie === "Aromatique") ? "selected" : "" ?>>Aromatique</option>
                            <option value="Arbre fruitier" <?php echo($categorie === "Arbre fruitier") ? "selected" : "" ?>>Arbre fruitier</option>
                            <option value="Succulente" <?php echo($categorie === "Succulente") ? "selected" : "" ?>>Succulente</option>
                        </select>
                    </div>
                    <div>
                        <label for="tri" class="sr-only">Trier par</label>
                        <select id="tri" name="tri" class="w-full border border-stone-300 rounded-lg p-2">
                            <option value="">Aucun tri</option>
                            <option value="nom-asc" <?php echo ($tri === 'nom-asc') ? 'selected' : '' ?>>Nom (A-Z)</option>
                            <option value="nom-desc" <?php echo ($tri === 'nom-desc') ? 'selected' : '' ?>>Nom (Z-A)</option>
                            <option value="prix-asc" <?php echo ($tri === 'prix-asc') ? 'selected' : '' ?>>Prix croissant</option>
                            <option value="prix-desc" <?php echo ($tri === 'prix-desc') ? 'selected' : '' ?>>Prix décroissant</option>
                            <option value="quantite" <?php echo ($tri === 'quantite') ? 'selected' : '' ?>>Quantité</option>
                        </select>
                    </div>
                </div>
                <button type="submit">Rechercher</button>
            </form>  

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <?php
                foreach ($plantes as $plante) {

                    echo '<article class="border border-stone-200 rounded-xl p-4 shadow-sm bg-white">';

                    echo '<img src="' . htmlspecialchars($plante['image_plant']) . '" class="w-full h-44 object-cover rounded-xl mb-3">' ;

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

                    echo '</article>';
                }
                ?>

            </div>

        </section>

    </main>

    <footer class="border-t border-stone-200 text-center text-stone-500 text-sm p-6">
        FloraDesk Admin — YouCode 2026
    </footer>

</body>
</html>
