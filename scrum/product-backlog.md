# Product Backlog : Blog des Lauréats

## 1. Règles du Backlog

- **Format User Story :** « En tant que [persona], je veux [action] afin de [bénéfice]. »
- **Critères INVEST :** Indépendante, Négociable, avec de la Valeur, Estimable, Petite et Testable.
- **Estimation :** Story Points selon la suite de Fibonacci : 1, 2, 3, 5, 8.
- **Priorisation MoSCoW :** Must Have, Should Have, Could Have et Won't Have.

## 2. Grands Blocs (Epics)

- **Epic 1 — Lecture & Recherche :** accueil, lecture d'articles, catégories, tags et recherche rapide.
- **Epic 2 — Auteurs & Profils :** connexion, profil lauréat et annuaire.
- **Epic 3 — Rédaction & Modération :** création, modification, soumission et validation des articles.
- **Epic 4 — Administration, Rôles & API :** gestion des catégories et des tags, rôles, permissions et API JSON.

## 3. Liste des User Stories (MoSCoW)

### Must Have (Indispensable)

- **US-01 — Lire un article (Epic 1, 2 pts) :** En tant que lecteur, je veux lire un article publié dans son intégralité afin de découvrir les conseils et expériences d'un lauréat.
- **US-02 — Voir les derniers articles (Epic 1, 3 pts) :** En tant que lecteur, je veux consulter les derniers articles sur la page d'accueil afin de découvrir les nouvelles publications.
- **US-03 — Filtrer et gérer les catégories (Epics 1 et 4, 5 pts) :** En tant que lecteur, je veux filtrer les articles par catégorie afin de trouver rapidement les sujets qui m'intéressent ; en tant qu'administrateur, je veux créer, modifier et supprimer les catégories afin d'organiser le contenu du blog.
- **US-04 — Se connecter et modifier son profil (Epic 2, 3 pts) :** En tant que lauréat, je veux me connecter et mettre à jour mon profil afin de présenter mon parcours et mes compétences.
- **US-05 — Rédiger un article avec des tags (Epic 3, 5 pts) :** En tant que lauréat, je veux créer et modifier mes articles et leur associer des tags afin de partager et organiser mes expériences.
- **US-06 — Soumettre un article pour validation (Epic 3, 5 pts) :** En tant que lauréat, je veux enregistrer mon article en brouillon puis le soumettre afin qu'il soit vérifié avant sa publication. Le cycle prévu est : `brouillon → en attente → publié → archivé`.
- **US-07 — Rechercher sans recharger la page (Epic 1, 5 pts) :** En tant que lecteur, je veux rechercher et filtrer les articles instantanément afin de trouver un contenu sans recharger la page.
- **US-08 — Modérer les articles et gérer les permissions (Epic 4, 5 pts) :** En tant que modérateur, je veux consulter les articles en attente, les approuver ou les refuser et gérer les accès selon les rôles afin de garantir la qualité et la sécurité du blog.

### Should Have (Utile)

- **US-09 — Consulter l'annuaire des lauréats (Epic 2, 3 pts) :** En tant que lecteur, je veux consulter l'annuaire et les profils publics des lauréats afin de découvrir leurs parcours et leurs compétences.
- **US-10 — Afficher le temps de lecture (Epic 1, 1 pt) :** En tant que lecteur, je veux voir une estimation du temps de lecture sur chaque article afin de choisir plus facilement le contenu à consulter.
- **US-11 — Accéder aux données via l'API JSON (Epic 4, 3 pts) :** En tant que développeur d'une application cliente, je veux accéder aux ressources autorisées via une API JSON sécurisée avec Laravel Sanctum afin d'échanger des données avec le blog.

### Could Have (Confort)

- **US-12 — Partager un article (Epic 1, 2 pts) :** En tant que lecteur, je veux partager un article via un lien ou les réseaux sociaux afin de faire découvrir son contenu à d'autres personnes.


## 4. Récapitulatif des estimations

| Priorité | User Stories | Total |
|---|---|---:|
| Must Have | US-01 à US-08 | 33 SP |
| Should Have | US-09 à US-11 | 7 SP |
| Could Have | US-12 | 2 SP |
| **Total** | **12 User Stories** | **42 SP** |
