# Architecture du système

```mermaid
flowchart LR
    F[Freelance] --> UI[Interface Blade]
    UI --> C[Contrôleurs minces]
    C --> S[Classes Service]
    S --> M[Modèles Eloquent]
    M --> DB[(MySQL / SQLite)]
    C --> V[Validation et autorisation]
```

## Couches

- **Présentation :** routes web et vues Blade responsive.
- **Contrôleurs :** valident la requête, délèguent le travail et choisissent la réponse.
- **Services :** orchestrent les règles métier et opérations financières.
- **Modèles :** définissent les relations et l'accès aux données via Eloquent.
- **Base :** MySQL en déploiement, SQLite possible en développement et tests.

Les services ne remplacent pas la validation d'entrée ou les transactions de base de données. Les opérations qui modifient plusieurs montants liés doivent être atomiques.
