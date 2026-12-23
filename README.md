# Gestion de Freelances

**Gérer les freelances, leurs services et les commandes — en un seul endroit.**

Gestion de Freelances est une application d'administration Laravel/MySQL qui
centralise les profils des freelances, les catégories de services, les
services proposés (gigs) et le suivi des commandes, avec un tableau de bord
et des statistiques.

> **Expliquer le projet en 30 secondes :** « C'est un back-office où
> l'administrateur ajoute un freelance, crée ses services classés par
> catégorie avec prix et image, puis suit les commandes et change leur
> statut. Tout est stocké dans MySQL et affiché dans un dashboard. »

---

## 1. Le problème et la réponse

Gérer des freelances et leurs prestations à la main (fichiers, messages,
tableurs) fait perdre l'information : profils pas à jour, services mal
classés, commandes oubliées. L'application centralise trois besoins :

1. **Centraliser** — profils freelances, coordonnées, images et liens sociaux.
2. **Organiser** — services rattachés à un freelance et à une catégorie.
3. **Suivre** — commandes consultables, statuts modifiables, statistiques.

## 2. Fonctionnalités

### Administration (périmètre du MVP)

- Tableau de bord : totaux freelances / catégories / services / commandes.
- CRUD complet des freelances (avec image et liens sociaux).
- CRUD complet des catégories de services.
- CRUD complet des services, chaque service lié à un freelance et une catégorie.
- Consultation des commandes et modification de leur statut.
- Upload d'images contrôlé (extension, type MIME, taille).

### Hors périmètre MVP

Inscription publique, espace client ou freelance connecté, messagerie,
paiement en ligne, marketplace publique et application mobile séparée ne font
**pas** partie de la première version. C'est un outil d'administration.

## 3. Stack technique

| Couche | Technologie | Rôle |
|---|---|---|
| Backend | **PHP 8.5 + Laravel 13** | Requêtes, règles métier, pages HTML et réponses JSON |
| Base de données | **MySQL 8.0** | Persistance des données relationnelles du projet |
| Interface | **Tailwind CSS v4 + Preline UI** | Mise en page responsive |
| Interactions | **Alpine.js** | Menus, filtres et recherche rapide |
| Authentification et API | **Laravel + Sanctum** | Connexion, Policies, Gates, rôle `UserRole` et jetons JSON |
| Tests | **PHPUnit** | Tests automatisés |
| Historique du code | **Git** | Suivi des changements et travail par étapes |

Détail : [stack technique](docs/cadrage/stack-technique.md).

## 4. Architecture

```text
Navigateur (Tailwind CSS / Preline UI / Alpine.js)
        |
   Routes Laravel → contrôleurs → vues Blade
        |
   Eloquent / Laravel Sanctum
        |
    MySQL 8.0
```

La sécurité s'appuie sur les protections natives de Laravel, les Policies et
Gates, ainsi que Sanctum pour les jetons d'API JSON.

## 5. Modèle de données

Modèle fonctionnel du back-office — **4 tables** :

| Table | Rôle |
|---|---|
| `freelance` | Profils : identité, coordonnées, image, liens sociaux |
| `categorie_service` | Catégories de services |
| `service` | Prestations : titre, description, prix, image, freelance + catégorie |
| `commande` | Commandes : service commandé, date, montant, statut |

Relations : un freelance propose plusieurs services ; une catégorie regroupe
plusieurs services ; un service peut recevoir plusieurs commandes.
Le schéma évolue avec les migrations Laravel dans `src/database/migrations/`.

## 6. Sécurité et rôles

- Un seul rôle au MVP : **administrateur**.
- Authentification et autorisation avec Laravel, Policies, Gates et `UserRole`.
- Sanctum gère les jetons d'accès aux API JSON.
- Uploads : extension, type MIME et taille vérifiés avant enregistrement.
- Aucun mot de passe ni secret commité dans Git.

## 7. État du projet

> **Statut Sprint 0 :** cadrage, analyse, conception, backlog, rapport et
> présentation sont rédigés dans ce dossier. Le socle Laravel se trouve dans
> `src/`.

- ✅ Note de cadrage, vision produit, personas et carte d'empathie.
- ✅ User flow, UI kit et maquette HTML du dashboard
  (`docs/conception/maquettes/index.html`).
- ✅ Product Backlog Scrum : 6 sprints, user stories priorisées.
- ✅ Rapport en 19 chapitres et présentation Sprint 0.
- ⚠️ À faire : compléter les fonctionnalités métier et valider leur
   intégration avec MySQL 8.0.

## 8. Installation (développement local)

Prérequis : PHP 8.5, Composer, Node.js/npm, MySQL 8.0 et Git.

1. Depuis `src/`, installer les dépendances avec `composer install`.
2. Configurer les paramètres MySQL dans `src/.env` et générer la clé avec
   `php artisan key:generate`.
3. Créer ou mettre à jour le schéma avec `php artisan migrate`.
4. Installer les dépendances frontend et compiler les assets avec
   `npm install` puis `npm run build`.
5. Démarrer le serveur local avec `php artisan serve`.

## 9. Tests

Lancer les tests automatisés avec `php artisan test`. Les tests couvrent les
routes, les fonctionnalités CRUD, les uploads et les règles de sécurité.
Résultats à consigner dans
[`sprints/pv-review-0.md`](sprints/pv-review-0.md) après exécution réelle.

## 10. Méthode de travail — Scrum

| Sprint | Objectif |
|---|---|
| Sprint 0 | Fondations : cadrage, conception, maquette, environnement |
| Sprint 1 | CRUD freelances et catégories |
| Sprint 2 | CRUD services (liens freelance + catégorie, images) |
| Sprint 3 | Commandes : consultation, statuts, dashboard |
| Sprint 4 | Recherche, filtres, sécurité des uploads |
| Sprint 5 | Tests, polish, rapport final et présentation |

Détail : [`scrum/product-backlog.md`](scrum/product-backlog.md).

## 11. Questions fréquentes

**Pourquoi Laravel ?** Laravel fournit le socle serveur, l'authentification,
les protections de sécurité et les outils de test du projet.

**Y a-t-il un espace client ?** Non, hors MVP : seule l'administration existe.

**Où est le code ?** Dans le dossier `src/`.

## 12. Documentation du projet

- Cadrage : `docs/cadrage/` · Analyse : `docs/analyse/`
- Conception : `docs/conception/` · Produit : `docs/produit/`
- Scrum : `scrum/` et `sprints/` · Rapport : `rapport/`
- Présentation : `presentation/`

## 13. Évolutions possibles

Espace freelance et client connectés, recherche publique de services, avis,
paiement en ligne et extension de l'API JSON avec Sanctum.
