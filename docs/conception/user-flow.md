# User Flow — Page d'accueil du Blog des Lauréats

## 1. Acteurs et objectifs

- **Youssef :** consulter les articles et rechercher des conseils.
- **Sara :** accéder à son espace lauréat pour partager des articles.
- **Visiteur :** découvrir le blog et lire les témoignages.

## 2. Diagramme Mermaid

```mermaid
flowchart TD
    A[Accueil /] --> B[Navbar et Hero Section]
    B --> C{Choisir une action}

    C -->|Recherche| D[Saisir un mot-clé]
    C -->|Filtre| E[Choisir une catégorie]
    C -->|Explorer| F[Afficher les articles]
    C -->|Espace Lauréat| L[Page Login]

    D --> G[Afficher les résultats]
    E --> G
    F --> H[Cartes des articles]
    G --> I{Résultats trouvés ?}

    I -->|Oui| H
    I -->|Non| J[Aucun article trouvé]
    J --> C

    H --> K{Choisir une action}
    K -->|Lecture rapide| M[Modale de lecture]
    K -->|Voir auteur| N[Fiche lauréat]
    K -->|Pagination| O[Page suivante]
    O --> H

    M --> P[Lire l'article complet]
    N --> P
```

## 3. Description des étapes

1. **Navbar :** permet d'accéder à l'accueil, aux articles et à l'espace lauréat.
2. **Hero Section :** présente le Blog des Lauréats.
3. **Recherche et filtres :** permettent de trouver des articles par mot-clé ou catégorie.
4. **Cartes :** affichent les titres, images et descriptions des articles.
5. **Lecture rapide :** permet de consulter un aperçu dans une modale.
6. **Fiche lauréat :** présente les informations de l'auteur.
7. **Pagination :** permet de consulter les autres articles.

## 4. Cas particuliers

- **État vide :** afficher « Aucun article trouvé » si aucun résultat ne correspond.
- **Mobile :** adapter le menu, les filtres et les cartes à la taille de l'écran.
- **Erreur :** afficher un message et proposer de réessayer.
- **Espace Lauréat :** rediriger Sara vers `/login`.

## 5. Conclusion

Ce User Flow décrit le parcours des visiteurs, des apprenants et des lauréats sur la page d'accueil. Il facilite la navigation et permet d'identifier les différentes actions et situations possibles.