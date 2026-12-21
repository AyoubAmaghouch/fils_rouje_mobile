# Diagramme de cas d'utilisation

```mermaid
flowchart LR
    F[Freelance]
    C[Client]
    F --> A[Gérer les clients]
    F --> B[Gérer les projets et missions]
    F --> D[Planifier les tâches]
    F --> E[Préparer et suivre les devis]
    F --> G[Émettre les factures]
    F --> H[Enregistrer les paiements]
    F --> I[Consulter le tableau de bord]
    C -. reçoit devis et factures .-> E
    C -. règle une facture .-> H
```
