# Gestion de Freelances

**Gérer les freelances, leurs services et les commandes — en un seul endroit.**

Gestion de Freelances est une application d'administration PHP/MySQL qui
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
| Backend | **PHP 8+** (sans framework au Sprint 0) | Pages d'administration, logique CRUD |
| Accès données | **PDO** | Connexion MySQL, requêtes préparées |
| Base de données | **MySQL** | 4 tables relationnelles |
| Frontend | **HTML5, CSS3, JavaScript** | Interface responsive, confirmations |
| Serveur local | **XAMPP / Apache** | Développement et démonstration |
| Versions | **Git + GitHub** | Branches par sprint (`sprint0`, …) |
| Modélisation | **Mermaid / UML** | Cas d'utilisation, diagramme de classes |

Détail : [stack technique](docs/cadrage/stack-technique.md).

## 4. Architecture

```text
Navigateur (HTML/CSS/JS)
        |
   Pages PHP admin/  (formulaires + validation)
        |
   includes/ + config/database.php  (connexion PDO)
        |
      MySQL (base `freelance`)
```

Règles du projet : requêtes préparées partout, échappement à l'affichage,
validation côté serveur, confirmation avant suppression, suppression bloquée
ou contrôlée quand des enregistrements liés existent.

## 5. Modèle de données

Base `freelance` — **4 tables** :

| Table | Rôle |
|---|---|
| `freelance` | Profils : identité, coordonnées, image, liens sociaux |
| `categorie_service` | Catégories de services |
| `service` | Prestations : titre, description, prix, image, freelance + catégorie |
| `commande` | Commandes : service commandé, date, montant, statut |

Relations : un freelance propose plusieurs services ; une catégorie regroupe
plusieurs services ; un service peut recevoir plusieurs commandes.
Le schéma exact est porté par `session1/réalisastion/database.sql`
(à ajouter au dépôt, voir section 7).

## 6. Sécurité et rôles

- Un seul rôle au MVP : **administrateur**.
- Requêtes préparées PDO : aucune donnée de formulaire concaténée en SQL.
- Échappement HTML à l'affichage, validation des champs obligatoires.
- Uploads : extension, type MIME et taille vérifiés avant enregistrement.
- Aucun mot de passe ni secret commité dans Git.

## 7. État du projet

> **Statut Sprint 0 :** cadrage, analyse, conception, backlog, rapport et
> présentation sont rédigés dans ce dossier. Le code PHP existant doit être
> ajouté au dépôt pour que le démarrage ci-dessous fonctionne.

- ✅ Note de cadrage, vision produit, personas et carte d'empathie.
- ✅ User flow, UI kit et maquette HTML du dashboard
  (`docs/conception/maquettes/index.html`).
- ✅ Product Backlog Scrum : 6 sprints, user stories priorisées.
- ✅ Rapport en 19 chapitres et présentation Sprint 0.
- ⚠️ À faire : pousser `session1/réalisastion/` + `database.sql` dans le
  dépôt, puis vérifier l'installation XAMPP de bout en bout.

## 8. Installation (développement local)

Prérequis : XAMPP (Apache + MySQL + PHP 8+), Git.

1. Démarrer Apache et MySQL depuis XAMPP.
2. Importer `session1/réalisastion/database.sql` dans phpMyAdmin
   (base `freelance`).
3. Vérifier les paramètres MySQL dans
   `session1/réalisastion/config/database.php`.
4. Ouvrir `session1/réalisastion/admin/` via le serveur Apache
   (par exemple `http://localhost/.../admin/`).

## 9. Tests

Vérifications du Sprint 0 : syntaxe PHP (`php -l` sur chaque fichier),
connexion PDO, import SQL sans erreur, CRUD de chaque entité, upload image
valide et invalide, suppression avec enregistrements liés, affichage
responsive mobile et desktop. Résultats à consigner dans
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

**Pourquoi pas de framework au Sprint 0 ?** Le périmètre validé est un
back-office PHP/PDO simple, adapté au projet étudiant ; une migration
Laravel pourra être étudiée après le MVP.

**Y a-t-il un espace client ?** Non, hors MVP : seule l'administration existe.

**Où est le code ?** Dans `session1/réalisastion/` — à pousser dans le dépôt
(voir section 7).

## 12. Documentation du projet

- Cadrage : `docs/cadrage/` · Analyse : `docs/analyse/`
- Conception : `docs/conception/` · Produit : `docs/produit/`
- Scrum : `scrum/` et `sprints/` · Rapport : `rapport/`
- Présentation : `presentation/`

## 13. Évolutions possibles

Espace freelance et client connectés, recherche publique de services, avis,
paiement en ligne, API pour une application mobile, migration Laravel.
