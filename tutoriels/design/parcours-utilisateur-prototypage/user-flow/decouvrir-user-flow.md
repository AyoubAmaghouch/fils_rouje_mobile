# Découvrir le User Flow

Un User Flow décrit les étapes d'un utilisateur pour atteindre un objectif.

## Exemple : suivre une mission jusqu'à son paiement

```mermaid
flowchart TD
    A[Créer un client] --> B[Créer une mission]
    B --> C[Planifier des tâches]
    B --> D[Préparer un devis]
    D --> E{Accepté ?}
    E -->|Oui| F[Suivre la mission]
    F --> G[Émettre une facture]
    G --> H[Enregistrer un paiement]
    H --> I[Voir le solde restant]
    E -->|Non| J[Modifier ou archiver le devis]
```

Le parcours doit montrer les décisions, erreurs possibles et retours vers les étapes précédentes. Vérifier la maquette avec un freelance avant de détailler tous les écrans.
