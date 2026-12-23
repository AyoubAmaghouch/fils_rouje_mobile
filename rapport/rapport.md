# Rapport de Projet : Gestion de Freelances

---



---

# Remerciements

Je remercie l'équipe pédagogique de Solicode Tanger, mon formateur et les personnes qui m'ont aidé à cadrer ce projet fil rouge, ainsi que les freelances dont les besoins ont inspiré les personas de Gestion de Freelances.

---

# Table des matières

1. Remerciements
2. Table des matières
3. Introduction
4. Contexte du projet
5. Cahier des charges
6. Méthodologie de travail
7. Méthode SCRUM
8. Design thinking
9. Planification
10. Carte d'empathie
11. Définition du problème
12. Idéation
13. Diagramme de cas d'utilisation
14. Conception
15. Diagramme de classes
16. Maquettes
17. Réalisation
18. Interfaces
19. Conclusion

---

# Introduction

Gestion de Freelances est une application d'administration construite avec
PHP 8.5, Laravel 13 et MySQL 8.0. Elle centralise les profils des freelances,
les catégories de services, les services proposés et les commandes. Ce
rapport présente le cadrage, la conception et la réalisation par sprints du
projet fil rouge.

---

# Contexte du projet

Projet fil rouge mobile, Solicode Tanger, développement web et mobile. Le besoin : remplacer la gestion dispersée des freelances et de leurs prestations par un back-office unique, simple et fiable.

---

# Cahier des charges

## Objectifs fonctionnels
Dashboard et statistiques ; CRUD freelances, catégories et services ; consultation des commandes et modification des statuts ; images et liens sociaux.

## Contraintes techniques
PHP 8.5, Laravel 13, MySQL 8.0, Tailwind CSS v4, Preline UI, Alpine.js,
Laravel Sanctum, PHPUnit et Git. Hors MVP : inscription publique, paiement,
messagerie, application mobile séparée.

---

# Méthodologie de travail

Approche Agile/Scrum, Design Thinking pour l'analyse des besoins, modélisation UML/Mermaid, développement incrémental sprint par sprint avec revue et rétrospective.

---

# Méthode de travail

## La méthode SCRUM
Product Backlog priorisé en user stories, sprints courts livrant un incrément fonctionnel, revue et rétrospective à chaque sprint.

### Organisation du projet en six sprints
Sprint 0 fondations ; Sprint 1 freelances et catégories ; Sprint 2 services ; Sprint 3 commandes et dashboard ; Sprint 4 recherche et sécurité ; Sprint 5 tests et finalisation.

---

# Design thinking

## Les étapes du Design Thinking
Empathie (personas Nadia, Yassine, Samira), définition du problème, idéation, prototypage (maquette du dashboard), test et ajustement avec le Product Owner.

---

# Planification

Six sprints, 14 user stories priorisées Must/Should/Could Have. Le Sprint 0 livre cadrage, conception, maquette et backlog ; les CRUD arrivent aux sprints 1 à 3.

---

# Carte d'empathie

## Persona
### Nadia, l'administratrice
Dit : « Où est la dernière commande ? » Fait : jongle entre fichiers et messages. Pense : une suppression peut casser des liens. Ressent : stress devant une commande oubliée. Pains : information dispersée. Gains : tout retrouver au même endroit.

### Samira, suivi des commandes
Pains : statuts peu lisibles. Gains : badges clairs et filtres rapides.

---

# Définition du problème

L'administrateur a besoin d'un endroit unique et fiable pour gérer freelances, services et commandes, parce que l'information dispersée crée des erreurs, des profils obsolètes et des commandes oubliées.

---

# Idéation

Idées retenues : dashboard de statistiques, CRUD par entité, services rattachés à un freelance et une catégorie, badges de statut, upload d'images contrôlé, recherche et filtres. Idées écartées du MVP : marketplace publique et paiement.

---

# Diagramme de cas d'utilisation

```mermaid
flowchart LR
  Admin([Administrateur]) --> D[Consulter le dashboard]
  Admin --> F[Gérer les freelances]
  Admin --> C[Gérer les catégories]
  Admin --> S[Gérer les services]
  Admin --> O[Consulter les commandes]
  Admin --> T[Changer le statut d'une commande]
```

---

# Conception

Architecture Laravel 13 : routes, contrôleurs, vues Blade et accès MySQL ;
sécurité native, Sanctum, UI kit responsive et user flows documentés dans
`docs/conception/`.

---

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

---

# Maquettes

Maquette HTML responsive du dashboard dans `docs/conception/maquettes/index.html` : navigation latérale, cartes statistiques et tableau des dernières commandes avec badges de statut.

---

# Réalisation

## Sprint 0 — Fondations
Cadrage, analyse, conception, maquette, backlog, rapport et présentation.

## Sprint 1 — Freelances et catégories
CRUD complet des deux entités.

## Sprint 2 — Services
CRUD services liés à un freelance et une catégorie, upload sécurisé.

## Sprint 3 — Commandes et dashboard
Consultation, statuts et statistiques.

## Sprint 4 — Recherche et qualité
Filtres, suppressions sûres.

## Sprint 5 — Finalisation
Tests, polish, rapport et présentation finale.

## État d'avancement honnête
Socle Laravel 13 présent dans `src/` ; les fonctionnalités métier restent à
réaliser sprint par sprint et à valider avec MySQL 8.0.

---

# Interfaces

Dashboard, listes et formulaires CRUD, détail de commande : interface responsive décrite par l'UI kit et la maquette Sprint 0.

---

# Conclusion

### Une base claire, construite progressivement.

Gestion de Freelances dispose d'un cadrage complet et d'un backlog priorisé pour livrer le MVP sprint après sprint : un back-office simple, cohérent et extensible.
