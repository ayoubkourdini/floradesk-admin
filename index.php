
<?php

require_once 'config.php';
require_once 'src/plantes.php';

$plantes = getAllPlantes($pdo);

$totalPlantes = count($plantes);
$totalStock = 0;
$valeurStock = 0;

foreach ($plantes as $plante) {
    $totalStock += $plante['stock'];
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

    <!-- Navigation -->
    <nav class="sticky top-0 z-10 bg-white/90 backdrop-blur border-b border-stone-200">
        <div class="max-w-6xl mx-auto flex items-center justify-between px-4 py-3">

            <a href="index.php" class="font-bold text-xl text-emerald-700">
                FloraDesk Admin
            </a>

            <ul class="flex gap-4 text-sm">
                <li>
                    <a href="#dashboard" class="hover:text-emerald-700">
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="#inventaire" class="hover:text-emerald-700">
                        Inventaire
                    </a>
                </li>
            </ul>

        </div>
    </nav>

    <!-- Header -->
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

    <main class="max-w-6xl mx-auto px-4 py-8 space-y-8">

        <!-- Dashboard -->
        <section id="dashboard">

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-center">

                <div class="bg-white rounded-2xl shadow-lg p-5">
                    <p class="text-4xl font-extrabold text-emerald-700">
                        <?= $totalPlantes ?>
                    </p>

                    <p class="text-sm text-stone-500">
                        Références
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-5">
                    <p class="text-4xl font-extrabold text-emerald-700">
                        <?= $totalStock ?>
                    </p>

                    <p class="text-sm text-stone-500">
                        Unités en stock
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-5">
                    <p class="text-4xl font-extrabold text-emerald-700">
                        <?= number_format($valeurStock, 2) ?> DH
                    </p>

                    <p class="text-sm text-stone-500">
                        Valeur de l'inventaire
                    </p>
                </div>

            </div>

        </section>

        <!-- Inventory -->
        <section id="inventaire" class="bg-white rounded-2xl shadow p-5">

            <h2 class="text-xl font-bold mb-4">
                Inventaire des plantes
            </h2>

            <?php if (empty($plantes)): ?>

                <p class="text-center text-stone-500 p-6">
                    Aucune plante disponible.
                </p>

            <?php else: ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <?php foreach ($plantes as $plante): ?>

                        <?php
                        $stockCritique = $plante['stock'] <= $plante['seuil_alerte'];
                        ?>

                        <article class="border rounded-xl p-4 shadow-sm
                            <?= $stockCritique ? 'border-red-400 bg-red-50' : 'border-stone-200 bg-white' ?>">

                            <div class="flex justify-between items-start gap-3">

                                <h3 class="font-bold text-lg">
                                    <?= htmlspecialchars($plante['nom']) ?>
                                </h3>

                                <?php if ($stockCritique): ?>

                                    <span class="bg-red-100 text-red-700 text-xs font-bold px-3 py-1 rounded-full">
                                        Stock critique
                                    </span>

                                <?php endif; ?>

                            </div>

                            <p class="text-sm text-stone-500 mt-2">
                                <?= htmlspecialchars($plante['categorie_nom']) ?>
                            </p>

                            <div class="flex justify-between mt-4 text-sm">

                                <p>
                                    Prix :
                                    <strong>
                                        <?= number_format((float) $plante['prix'], 2) ?> DH
                                    </strong>
                                </p>

                                <p>
                                    Stock :
                                    <strong>
                                        <?= (int) $plante['stock'] ?>
                                    </strong>
                                </p>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>

    </main>

    <footer class="border-t border-stone-200 text-center text-stone-500 text-sm p-6">
        FloraDesk Admin — YouCode 2026
    </footer>

</body>
</html>
