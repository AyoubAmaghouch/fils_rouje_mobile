# Gestion de Freelances

Application d'administration en PHP/MySQL pour gérer les freelances, leurs services, les catégories de services et les commandes.

## Fonctionnalités

- Tableau de bord et statistiques.
- CRUD des freelances.
- CRUD des catégories de services.
- CRUD des services (gigs).
- Consultation et modification des commandes.
- Gestion des images et des liens sociaux.

## Stack technique

- PHP 8+
- MySQL avec PDO
- HTML5, CSS3 et JavaScript
- XAMPP / Apache

## Organisation du dépôt

```text
.agents/              Règles d'assistance au développement
docs/                 Cadrage, analyse, architecture et conception
flux-travail/         Processus de développement
issues/               Tâches du projet
presentations/        Présentations du projet et des sprints
rapport/              Rapport et chapitres
scrum/                Vision produit et backlog
sprints/              Planification et suivi des sprints
tutoriels/            Tutoriels et ateliers
session1/
  réalisastion/       Application PHP existante
    admin/
    assets/
    config/
    includes/
  database.sql
  freelance.csv
  dependances_fonctionnelles_freelance.md
session3/
  backeend/           Travaux de la session suivante
```

## Base de données

La base `freelance` contient quatre tables :

- `freelance`
- `categorie_service`
- `service`
- `commande`

Le script SQL est disponible dans [session1/réalisastion/database.sql](session1/réalisastion/database.sql).

## Démarrage local

1. Démarrer Apache et MySQL depuis XAMPP.
2. Importer le fichier `session1/réalisastion/database.sql` dans phpMyAdmin.
3. Vérifier les paramètres MySQL dans `session1/réalisastion/config/database.php`.
4. Ouvrir `session1/réalisastion/admin/` depuis le navigateur via le serveur Apache.
