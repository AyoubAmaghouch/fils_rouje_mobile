# Rapport de projet - Gestion de Freelances

# Remerciements

Je remercie l'équipe pédagogique de Solicode Tanger pour son accompagnement durant la réalisation de ce projet. Je remercie également les personnes ayant partagé leurs besoins et leurs retours sur la gestion quotidienne d'une activité freelance.

# Table des matières

1. [Remerciements](#remerciements)
2. [Introduction](#introduction)
3. [Contexte du projet](#contexte-du-projet)
4. [Cahier des charges](#cahier-des-charges)
5. [Méthodologie de travail](#méthodologie-de-travail)
6. [Méthode Scrum](#méthode-scrum)
7. [Design Thinking](#design-thinking)
8. [Planification](#planification)
9. [Empathie](#empathie)
10. [Définition du problème](#définition-du-problème)
11. [Idéation](#idéation)
12. [Diagramme de cas d'utilisation](#diagramme-de-cas-dutilisation)
13. [Conception](#conception)
14. [Diagramme de classes](#diagramme-de-classes)
15. [Maquettes](#maquettes)
16. [Réalisation](#réalisation)
17. [Interfaces](#interfaces)
18. [Conclusion](#conclusion)

# Introduction

Gestion de Freelance est une application web de gestion d'activité indépendante. Elle vise à réunir les informations clients, la planification des missions et le suivi administratif des devis, factures et paiements.

Le projet est construit avec Laravel, Blade et une base relationnelle. L'architecture sépare les contrôleurs HTTP minces des services métier afin de faciliter les tests et l'évolution.

# Contexte du projet

Un freelance doit coordonner plusieurs clients et missions tout en respectant les échéances et en suivant les documents financiers. Lorsque ces informations sont réparties entre courriels, tableurs et fichiers, il devient difficile de conserver une vue fiable.

L'application cible d'abord le freelance comme utilisateur principal. Le client est une partie prenante liée aux devis, projets et factures ; un portail client n'est pas inclus par défaut dans le MVP.

# Cahier des charges

## Fonctions attendues

- Gérer les clients et leurs coordonnées.
- Créer des projets ou missions associés à des clients.
- Organiser les tâches avec statut, priorité et échéance.
- Créer et suivre des devis.
- Créer des factures et enregistrer les paiements.
- Afficher le montant facturé, payé et restant dû.

## Contraintes techniques

- Laravel et PHP.
- Architecture contrôleur mince → classe Service.
- Blade responsive et Tailwind CSS.
- MySQL en production, SQLite accepté en local.
- Authentification et contrôle d'accès aux données du freelance.
- Tests automatisés des règles métier.

## Hors périmètre initial

Paiement en ligne, comptabilité certifiée, déclarations fiscales et portail client connecté.

# Méthodologie de travail

Le projet suit une démarche d'imitation et d'apprentissage progressif. Les tutoriels fournissent un cadre initial, puis les besoins sont traduits en tâches vérifiables et en incréments fonctionnels.

La démarche combine Scrum pour l'organisation, Design Thinking pour comprendre les utilisateurs, 2TUP pour distinguer l'analyse fonctionnelle de l'analyse technique, et UML/Mermaid pour communiquer les modèles.

# Méthode Scrum

Le Product Backlog priorise les besoins du freelance. Chaque sprint possède un objectif, une sélection de user stories, une revue et une rétrospective.

Le Sprint 0 prépare le cadrage, les parcours, la modélisation et le socle technique. Les sprints de réalisation pourront ensuite livrer les clients/projets, tâches, devis, factures et paiements dans un ordre validé par le Product Owner.

# Design Thinking

La démarche Design Thinking permet de partir des problèmes vécus par le freelance avant de choisir une solution.

1. **Empathie :** comprendre le suivi quotidien des clients, missions, tâches et règlements.
2. **Définition :** formuler le problème de dispersion des informations et de visibilité financière.
3. **Idéation :** proposer un dashboard et des parcours métier reliés.
4. **Prototype :** représenter les écrans et interactions principales.
5. **Test :** recueillir des retours et ajuster le MVP.

# Planification

Le Sprint 0 couvre le cadrage et la préparation. Le Sprint 1 est proposé pour la gestion des clients et des projets, sous réserve de validation. Les tâches, devis, factures et paiements seront ordonnés selon leurs dépendances et la capacité de l'équipe.

Le détail du Sprint 0 est maintenu dans `sprints/sprint-0.md`; les décisions de planification sont suivies dans `sprints/sprints.md`.

# Empathie

Le freelance cherche à passer moins de temps à rassembler des informations dispersées. Il veut savoir quoi faire ensuite, quelles missions avancent et quelles factures nécessitent un suivi.

Le client, partie prenante, a besoin d'un périmètre, d'un prix et d'échéances compréhensibles. La carte détaillée se trouve dans `docs/analyse/empathie.md`.

# Définition du problème

Comment aider un freelance à relier ses clients, missions, tâches et documents financiers afin de réduire les oublis et de connaître rapidement l'état de son activité, sans prétendre remplacer un outil comptable certifié ?

La réponse proposée est une application web unique, organisée autour de parcours cohérents et d'un suivi explicite des statuts et soldes.

# Idéation

Les idées retenues pour le MVP sont :

- Un dashboard qui met en évidence les prochaines tâches et factures à suivre.
- Une fiche client reliée à ses projets.
- Des tâches ordonnées par échéance et statut.
- Un cycle de devis avec états brouillon, envoyé, accepté, refusé ou expiré.
- Des factures avec paiements partiels et calcul du solde restant.
- Un historique lisible des changements importants.

Les paiements en ligne et automatisations externes restent hors périmètre initial.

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

# Conception

L'application sépare l'interface Blade, les contrôleurs HTTP, les classes Service et les modèles Eloquent. Les routes exigent une identité utilisateur pour accéder aux données personnelles.

Les projets sont rattachés à des clients ; les tâches sont rattachées à des projets ; devis et factures sont rattachés à des clients et éventuellement à des projets ; les paiements sont rattachés aux factures.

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

# Maquettes

La maquette initiale présente un dashboard responsive avec navigation, projets actifs, tâches à venir, devis en attente et factures impayées. Elle est disponible dans `docs/conception/maquettes/`.

Les formulaires et listes devront réutiliser les composants de `docs/conception/ui-kit.md`.

# Réalisation

Le projet est créé avec Laravel dans `src/`. Les migrations versionnent le schéma, Eloquent représente les relations et les classes Service portent les traitements métier réutilisables.

Les changements sont développés par incréments, accompagnés de tests et vérifiés avant intégration. Les calculs financiers et les transitions d'état font l'objet de règles explicites.

# Interfaces

Les interfaces prévues pour le MVP sont :

- Tableau de bord de l'activité.
- Liste, détail et formulaire client.
- Liste, détail et formulaire projet.
- Vue de suivi des tâches.
- Éditeur et aperçu de devis.
- Liste et détail des factures.
- Historique des paiements et solde.

Toutes les pages privées doivent respecter l'authentification, l'isolation des données par utilisateur et les états de chargement, erreur et liste vide.

# Conclusion

Gestion de Freelance propose un cadre de travail pour centraliser l'activité indépendante, des clients et missions jusqu'au suivi des règlements. Le MVP privilégie la clarté des relations, la protection des données et la justesse du suivi financier.

Les règles fiscales, la devise et les besoins d'un éventuel portail client restent à confirmer avant un usage professionnel en production.
