<?php
require_once 'config.php';
require_once 'src/plantes.php';
require_once 'src/categories.php';
$categories = getAllCategories($pdo);
$erreurs = [];

$id = $_GET['id'] ?? '';

if(filter_var($id, FILTER_VALIDATE_INT) === false){
    echo "ID invalide";
    exit;
}

$plante = getPlantById($pdo, $id);
if(empty($plante)){
    echo "Plante introuvable";
    exit;
}
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $nom = trim($_POST['nom']);
    $categorie = trim($_POST['categorie']);
    $prix = trim($_POST['prix']);
    $stock = trim($_POST['stock']);
    $seuil_alerte = trim($_POST['seuil_alerte']);
    $image_plant = trim($_POST['image_plant']);

if(empty($nom)){
    $erreurs['nom'] = "Le nom de la plante est obligatoire.";
}

if(!is_numeric($prix) || $prix <= 0){
    $erreurs['prix'] = "Le prix doit être supérieur à 0.";
}

if(filter_var($stock, FILTER_VALIDATE_INT) === false || $stock < 0){
    $erreurs['stock'] = "Le stock doit être un entier supérieur ou égal à 0.";
}

if(filter_var($seuil_alerte, FILTER_VALIDATE_INT) === false || $seuil_alerte <= 0){
    $erreurs['seuil_alerte'] = "Le seuil d'alerte doit être un entier supérieur à 0.";
}

$categorieExiste = false;

foreach($categories as $category){
    if($categorie == $category['id']){
        $categorieExiste = true;
    }
}

if(!$categorieExiste){
    $erreurs['categorie'] = "Veuillez sélectionner une catégorie valide.";
}

if(!empty($image_plant) && filter_var($image_plant, FILTER_VALIDATE_URL) === false){
    $erreurs['image_plant'] = "Veuillez saisir une URL valide.";
}
if(empty($erreurs)){
    updatePlant($pdo, $id, $nom, $categorie, $prix, $stock, $seuil_alerte, $image_plant);
    header('Location: index.php');
    exit;
}
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une plante - FloraDesk Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-amber-50 text-stone-800">

    <nav class="sticky top-0 z-10 bg-white/90 backdrop-blur border-b border-stone-200">
        <div class="max-w-6xl mx-auto flex items-center justify-between px-4 py-3">
            <a href="index.php" class="font-bold text-xl text-emerald-700">
                FloraDesk Admin
            </a>
            <a href="index.php" class="text-sm hover:text-emerald-700">
                Retour à l'inventaire
            </a>
        </div>
    </nav>

    <header class="bg-green-600 text-white">
        <div class="max-w-6xl mx-auto px-4 pt-10 pb-12 text-center">
            <h1 class="text-4xl font-extrabold">Modifier une plante</h1>
            <p class="mt-3 text-emerald-100">
                Modifiez les informations de votre plante.
            </p>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8">
        <section class="max-w-xl mx-auto bg-emerald-800 text-white rounded-2xl shadow p-6">
            <h2 class="text-xl font-bold mb-4">Informations de la plante</h2>
<form method="POST" class="space-y-3">

    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <div>
        <label for="nom" class="block text-sm mb-1">Nom</label>
        <input id="nom" name="nom" type="text"
            value="<?php echo htmlspecialchars($nom ?? $plante['nom']); ?>"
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
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>"
                    <?php echo ($cat['id'] == ($categorie ?? $plante['categorie'])) ? 'selected' : ''; ?>>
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
        <label for="prix" class="block text-sm mb-1">Prix</label>
        <input id="prix" name="prix" type="number" step="0.01"
            value="<?php echo htmlspecialchars($prix ?? $plante['prix']); ?>"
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
            value="<?php echo htmlspecialchars($stock ?? $plante['stock']); ?>"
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
            value="<?php echo htmlspecialchars($seuil_alerte ?? $plante['seuil_alerte']); ?>"
            class="w-full rounded-lg p-2 text-stone-800">
        <?php if(isset($erreurs['seuil_alerte'])): ?>
            <p class="text-red-300 text-sm">
                <?php echo htmlspecialchars($erreurs['seuil_alerte']); ?>
            </p>
        <?php endif; ?>
    </div>

    <div>
        <label for="image_plant" class="block text-sm mb-1">Image URL</label>
        <input id="image_plant" name="image_plant" type="text"
            value="<?php echo htmlspecialchars($image_plant ?? $plante['image_plant'] ?? ''); ?>"
            class="w-full rounded-lg p-2 text-stone-800">
        <?php if(isset($erreurs['image_plant'])): ?>
            <p class="text-red-300 text-sm">
                <?php echo htmlspecialchars($erreurs['image_plant']); ?>
            </p>
        <?php endif; ?>
    </div>

    <button type="submit"
        class="w-full rounded-lg bg-emerald-600 text-white p-2 hover:bg-emerald-700">
        Modifier la plante
    </button>

</form>
        </section>
    </main>

    <footer class="border-t border-stone-200 text-center text-stone-500 text-sm p-6">
        FloraDesk Admin — YouCode 2026
    </footer>

</body>
</html>