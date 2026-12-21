# Diagramme de classes

```mermaid
classDiagram
  Freelance "1" --> "N" Service
  CategorieService "1" --> "N" Service
  Service "1" --> "N" Commande
  class Freelance { +id +nom +email +telephone +photo +liensSociaux }
  class CategorieService { +id +nom +description +image }
  class Service { +id +titre +description +prix +image }
  class Commande { +id +date +montant +statut }
```

Les champs exacts sont portés par le script `database.sql` du projet.
