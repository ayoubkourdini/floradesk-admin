<?php
require_once 'config.php';
require_once 'src/commandes.php';

$commandes = getAllCommandes($pdo);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commandes - FloraDesk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-stone-100 min-h-screen">

    <header class="bg-emerald-800 text-white p-6">
        <div class="max-w-6xl mx-auto">
            <h1 class="text-2xl font-bold">Gestion des commandes</h1>
            <p class="text-emerald-100 mt-1">Consultez toutes les commandes.</p>
        </div>
    </header>

    <main class="max-w-6xl mx-auto p-6">

        <div class="bg-white rounded-2xl shadow p-6">

            <h2 class="text-xl font-semibold text-stone-800 mb-6">
                Liste des commandes
            </h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    <thead class="bg-emerald-50 text-emerald-900">
                        <tr>
                            <th class="p-3">Numéro</th>
                            <th class="p-3">Date</th>
                            <th class="p-3">Client</th>
                            <th class="p-3">Statut</th>
                            <th class="p-3">Total</th>
                            <th class="p-3">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-stone-200">

                        <?php foreach($commandes as $commande): ?>
                            <tr class="hover:bg-stone-50">

                                <td class="p-3">
                                    #<?php echo (int) $commande['id']; ?>
                                </td>

                                <td class="p-3">
                                    <?php echo htmlspecialchars($commande['date_commande']); ?>
                                </td>

                                <td class="p-3">
                                    <?php echo htmlspecialchars($commande['client_nom']); ?>
                                </td>

                                <td class="p-3">
                                    <?php echo htmlspecialchars($commande['status']); ?>
                                </td>

                                <td class="p-3 font-semibold">
                                    <?php echo number_format((float) $commande['total'], 2); ?> DH
                                </td>

                                <td class="p-3">
                                    <a href="detail-commande.php?id=<?php echo (int) $commande['id']; ?>"
                                       class="text-emerald-700 hover:underline">
                                        Détail
                                    </a>
                                </td>

                            </tr>
                        <?php endforeach; ?>

                    </tbody>

                </table>
            </div>

        </div>

    </main>

</body>
</html>