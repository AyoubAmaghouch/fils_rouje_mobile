# Architecture technique

```mermaid
flowchart LR
    U[Administrateur] --> V[Pages PHP / HTML / CSS]
    V --> C[Logique CRUD PHP]
    C --> P[PDO]
    P --> M[(MySQL - freelance)]
```

## Organisation du projet

- `/admin` : Ã©crans d'administration.
- `/config` : configuration PDO.
- `/includes` : entÃªte et pied de page communs.
- `/assets/css` : styles.
- `/assets/js` : interactions JavaScript.
- `/assets/uploads` : images des freelances et services.
