# Product Backlog — Gestion de Freelances

## Definition of Ready
User story comprise, critères d'acceptation écrits, dépendances identifiées.

## Definition of Done
Code fonctionnel avec Laravel 13 et MySQL 8.0, validation serveur, tests
PHPUnit réussis, interface responsive, documentation à jour, commit Git.

## Sprint 0 — Fondations
### US-01 — Cadrage et documentation (3 points)
Note de cadrage, vision, personas, empathie rédigés et cohérents.
### US-02 — Conception (3 points)
User flow, UI kit et maquette dashboard responsive présentables.
### US-03 — Environnement et dépôt (2 points)
Environnement PHP 8.5/Laravel 13/MySQL 8.0 vérifié, application dans `src/`,
code poussé dans le dépôt.

## Sprint 1 — Freelances et catégories
### US-04 — Gérer les freelances (5 points)
CRUD complet avec image et liens sociaux ; validation des champs.
### US-05 — Gérer les catégories (3 points)
CRUD complet des catégories de services.

## Sprint 2 — Services
### US-06 — Gérer les services (5 points)
CRUD, chaque service lié à un freelance et une catégorie, prix et image.
### US-07 — Upload sécurisé (3 points)
Extension, MIME et taille vérifiés ; refus explicite si invalide.

## Sprint 3 — Commandes et dashboard
### US-08 — Consulter les commandes (3 points)
Liste et détail : service, date, montant, statut.
### US-09 — Modifier le statut (2 points)
Changement de statut avec badge visible dans la liste.
### US-10 — Dashboard statistiques (3 points)
Totaux des 4 entités et dernières commandes.

## Sprint 4 — Recherche et qualité
### US-11 — Recherche et filtres (3 points)
Filtrer freelances, services et commandes ; état vide clair.
### US-12 — Suppressions sûres (2 points)
Confirmation et contrôle des enregistrements liés.

## Sprint 5 — Finalisation
### US-13 — Tests et polish (3 points)
Scénarios de test exécutés, responsive vérifié, messages d'erreur propres.
### US-14 — Rapport et présentation finale (2 points)
Rapport compilé, présentation prête, démonstration répétée.
