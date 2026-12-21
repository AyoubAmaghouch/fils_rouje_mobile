# Parcours utilisateur

```mermaid
flowchart TD
    A[Connexion freelance] --> B[Tableau de bord]
    B --> C[Créer ou choisir un client]
    C --> D[Créer un projet / mission]
    D --> E[Planifier les tâches]
    D --> F[Préparer un devis]
    F --> G{Devis accepté ?}
    G -->|Oui| H[Suivre la mission]
    H --> I[Émettre une facture]
    I --> J[Enregistrer un paiement]
    J --> K[Consulter le solde restant]
    G -->|Non| L[Mettre à jour ou archiver le devis]
```

## Parcours principaux

1. Créer un client et ses coordonnées.
2. Créer une mission rattachée à ce client.
3. Décomposer la mission en tâches avec échéances.
4. Préparer un devis, puis suivre son statut.
5. Créer une facture liée à une mission.
6. Enregistrer un ou plusieurs paiements et consulter le solde.
