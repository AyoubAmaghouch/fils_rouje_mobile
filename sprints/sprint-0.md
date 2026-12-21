# Sprint 0 - Cadrage, conception et préparation technique

## Informations générales

- **Projet :** Gestion de Freelance
- **Durée indicative :** 10 jours ouvrés
- **Branche :** `sprint0`
- **Statut :** préparation
- **Stack :** Laravel, PHP, Blade, Tailwind CSS, MySQL/SQLite

## Sprint Goal

Disposer d'un projet documenté et exécutable localement, avec besoins clarifiés, parcours principaux définis, modèle métier esquissé et base Laravel testée.

## Travail à réaliser

### 1. Initialisation et cadrage

- Vérifier le dépôt, la branche `sprint0` et les conventions Git.
- Formaliser vision produit, limites MVP et risques.
- Établir le backlog initial des clients, projets, tâches, devis, factures et paiements.

### 2. Design Thinking et conception

- Décrire les besoins du freelance et du client.
- Définir les parcours métier principaux.
- Concevoir une maquette responsive du tableau de bord.
- Produire les diagrammes de contexte, cas d'utilisation et classes.

### 3. Préparation technique

- Créer `src/` avec Laravel.
- Configurer `.env` localement sans versionner les secrets.
- Vérifier la connexion SQLite locale et les migrations.
- Préparer `app/Services/` et les règles d'architecture.
- Exécuter les tests automatisés.

## Organisation indicative

| Jours | Activités | Résultat |
|---|---|---|
| 1-2 | Dépôt, cadrage, vision et risques | Périmètre validable |
| 3-4 | Personas, empathie et backlog | Besoins priorisés |
| 5-6 | User flow, diagrammes et maquettes | Conception initiale |
| 7-9 | Laravel, base locale, architecture et tests | Socle exécutable |
| 10 | Revue et rétrospective | Sprint évalué |

## Definition of Done

- [ ] Le README décrit le projet et les commandes de démarrage.
- [ ] Le MVP distingue explicitement le freelance utilisateur du client.
- [ ] Les parcours clients, projets, tâches, devis, factures et paiements sont documentés.
- [ ] Les diagrammes Mermaid et la maquette sont présents.
- [ ] Laravel démarre avec la configuration locale.
- [ ] Les migrations s'exécutent sur SQLite.
- [ ] `php artisan test` passe.
- [ ] Aucun `.env`, secret ou donnée réelle n'est versionné.
- [ ] Le Product Owner peut examiner les livrables.
