# FloraDesk Admin

## Le projet

FloraDesk Admin est une application web de gestion destinée à une pépinière. Elle permet à la gérante et aux employés de gérer les plantes, suivre les stocks et consulter les commandes. L'objectif est de faciliter la gestion quotidienne et de réduire les erreurs.

## Installation

### Prérequis
- Docker et Docker Compose
- PHP 8 ou supérieur
- MySQL

### Étapes

1. Cloner le dépôt :

   ```bash
   git clone https://github.com/ayoubkourdini/floradesk-admin.git
   cd floradesk-admin
   ```

2. Démarrer la base de données :

   ```bash
   docker compose up -d
   ```

3. Charger les scripts SQL dans l'ordre :
   - `database/schema.sql`
   - `database/data.sql`

4. Démarrer le serveur PHP depuis le dossier du projet :

   ```bash
   php -S localhost:8000
   ```

5. Ouvrir l'application dans le navigateur :

   http://localhost:8000

## Fonctionnalités

- ✅ Affichage de la liste des plantes.
- ✅ Recherche et filtrage des plantes.
- ✅ Ajout d'une plante.
- ✅ Modification d'une plante.
- ✅ Suppression d'une plante.
- ✅ Affichage des alertes de stock critique.
- ✅ Affichage de la liste des commandes.
- ⏳ Affichage du détail d'une commande.
- ⏳ Finalisation du tableau de bord.

## Sécurité

Plusieurs mesures de sécurité sont mises en place :

- Utilisation de PDO pour la connexion à la base de données.
- Utilisation des requêtes préparées pour limiter les risques d'injection SQL.
- Validation des données côté serveur.
- Utilisation de `htmlspecialchars()` pour sécuriser l'affichage des données.
- Utilisation de la méthode POST pour les opérations de modification et de suppression.

## Captures d'écran

Les captures d'écran seront ajoutées dans le dossier `docs/screenshots/`.

- Liste des plantes : `docs/screenshots/plantes.png`
- Formulaire avec erreurs : `docs/screenshots/formulaire-erreurs