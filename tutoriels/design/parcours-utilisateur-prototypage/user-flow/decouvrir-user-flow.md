# Découvrir le User Flow

## 1. Définition

Le User Flow est un schéma qui représente les étapes suivies par un utilisateur pour atteindre un objectif dans une application.

## 2. Objectif

Faciliter la navigation et organiser les étapes du parcours utilisateur.

## 3. Diagramme Mermaid — Gestion des Véhicules V2

```mermaid
flowchart TD
    A[Accueil] --> B[Afficher les véhicules]
    B --> C[Rechercher un véhicule]
    C --> D{Résultat trouvé ?}
    D -->|Oui| E[Afficher les résultats]
    E --> F[Consulter les détails]
    D -->|Non| G[Aucun véhicule trouvé]
    G --> C
```

## 4. Conclusion

Le User Flow permet de visualiser le parcours de l'utilisateur, ses actions et ses choix. Il aide à concevoir une application simple et facile à utiliser.