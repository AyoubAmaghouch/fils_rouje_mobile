# Diagramme de classes

```mermaid
classDiagram
    User "1" --> "*" Client : possède
    Client "1" --> "*" Project : commande
    Project "1" --> "*" Task : contient
    Client "1" --> "*" Quote : reçoit
    Client "1" --> "*" Invoice : reçoit
    Project "0..1" --> "*" Quote : concerne
    Project "0..1" --> "*" Invoice : concerne
    Invoice "1" --> "*" Payment : réglée par
    class User
    class Client
    class Project
    class Task
    class Quote
    class Invoice
    class Payment
```
