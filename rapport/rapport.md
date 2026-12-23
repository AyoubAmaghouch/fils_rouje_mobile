# Rapport de projet - Gestion de Freelances

# Remerciements
Je tiens à exprimer ma profonde et sincère gratitude envers toutes les personnes qui ont contribué, de près ou de loin, à l'aboutissement de ce projet de fin d'études. Ce travail n'aurait pu voir le jour sans leur précieux concours, leur engagement et leur bienveillance.

En premier lieu, j'adresse mes remerciements les plus chaleureux à M. ES-SARRAJ Fouad., mon encadrante pédagogique, dont les conseils avisés, la rigueur scientifique et la disponibilité permanente ont été des guides indispensables tout au long de la conduite de ce projet. Ses orientations méthodologiques et ses retours critiques ont considérablement enrichi la qualité de ce travail.

Je remercie également l'ensemble du corps professoral et administratif de Solicode pour la qualité de la formation dispensée, qui m'a fourni les outils conceptuels et techniques nécessaires à la réalisation de ce projet. Chaque cours, chaque atelier pratique et chaque projet académique ont contribué à forger les compétences mobilisées dans ce mémoire.

Ma reconnaissance va également à mes camarades de promotion pour les échanges intellectuels fructueux, l'entraide permanente et le partage de connaissances qui ont caractérisé notre cohabitation académique. Ces interactions ont nourri ma réflexion et stimulé ma créativité tout au long du processus de développement.

Enfin, je ne saurais clore ces remerciements sans exprimer ma profonde gratitude envers ma famille, dont le soutien moral et matériel m'a permis de mener mes études dans les meilleures conditions possibles. Leur foi en mes capacités a été le moteur de ma persévérance.

Merci à tous.

# Table des matières

- [Remerciements](#remerciements)
- [Introduction](#introduction)
- [Contexte du projet](#contexte-du-projet)
- [Cahier des charges](#cahier-des-charges)
- [Méthodologie de travail](#methodologie-de-travail)
- [Méthode de travail](#methode-de-travail)
- [Design thinking](#design-thinking)
- [Planification](#planification)
- [Branche fonctionnelle](#branche-fonctionnelle)
- [Carte d'empathie](#carte-dempathie)
- [Définition du problème](#definition-du-probleme)
- [Idéation](#ideation)
- [Diagramme de cas d'utilisation](#diagramme-de-cas-dutilisation)
- [Branche technique](#branche-technique)
- [Stack technologique](#stack-technologique)
- [Architecture du système](#architecture-du-systeme)
- [Prototype (fonctionnalités, classes)](#prototype-fonctionnalites-classes)
- [Conception](#conception)
- [Diagramme de classes](#diagramme-de-classes)
- [Maquettes](#maquettes)
- [Réalisation](#realisation)
- [Interfaces](#interfaces)
- [Méthode agile 2TUP](#23-2tup)
- [Conclusion](#conclusion)

# Introduction

Gestion de Freelances est une application web d'administration réalisée avec PHP et MySQL. Elle permet de gérer les informations des freelances, leurs services, les catégories de services et les commandes.

Le projet utilise PDO pour accéder à la base de données et des pages HTML/CSS pour fournir une interface d'administration.

# Contexte du projet

Le projet répond au besoin de centraliser les données de freelances et de leurs prestations. L'administrateur dispose d'un espace unique pour maintenir les profils, les catégories, les services et les commandes.

La base de données `freelance` organise ces informations autour de quatre entités relationnelles et de leurs clés étrangères.

# Cahier des charges

## Objectifs fonctionnels

- Afficher les statistiques principales sur le dashboard.
- Ajouter, consulter, modifier et supprimer les freelances.
- Gérer les catégories de services.
- Gérer les services et leurs liens vers les freelances et catégories.
- Consulter les commandes et modifier leur statut.
- Gérer les images et les liens sociaux des freelances.

## Contraintes techniques

- PHP 8 ou supérieur, sans framework PHP.
- MySQL avec accès PDO et requêtes préparées.
- HTML5, CSS3 et JavaScript lorsque nécessaire.
- Validation des formulaires et échappement des données affichées.
- Upload d'images avec vérification du type et de la taille.
- Interface d'administration responsive.

## Hors périmètre

- Espace client, inscription et connexion client.
- Paiement en ligne.
- Marketplace publique.
- Messagerie instantanée.

# Méthodologie de travail

# Méthode Scrum

Le travail est organisé en sprints avec un objectif, un backlog priorisé et des critères de validation. Le Sprint 0 prépare le cadrage, le modèle de données et l'environnement de développement. Les sprints suivants sont planifiés après validation du Product Owner.

Les tâches sont suivies dans `issues/`, le backlog produit est maintenu dans `scrum/product-backlog.md` et la planification détaillée se trouve dans `sprints/`.

# Design thinking

Ainsi, l'adoption de Scrum permet d'assurer une organisation progressive du travail autour du Gestion de Freelances. La collaboration, les revues de sprint et les ajustements réguliers servent à maintenir l'application alignée avec les besoins de ses utilisateurs.

## Design thinking

Le Design Thinking est une approche de résolution de problèmes centrée sur l’humain. Elle vise à comprendre en profondeur les besoins réels des utilisateurs afin de concevoir des solutions innovantes, utiles et adaptées. Cette méthode est largement utilisée dans les domaines du design, de la technologie, de l’éducation et de l’innovation pour répondre à des problématiques complexes.

![Design Thinking](../assets/design_thinking.jpg)

*Figure : Méthodologie Design Thinking*

Le Design Thinking est particulièrement utilisé pour :

- Encourager la créativité et l’innovation dans la conception de solutions ;
- Proposer des réponses réellement adaptées aux besoins des utilisateurs ;
- Favoriser la collaboration entre différentes équipes de travail ;
- Résoudre des problèmes complexes ou mal définis de manière structurée.

## Les étapes du Design Thinking

Le processus du Design Thinking se compose de plusieurs étapes essentielles :

- **Empathie (Empathize)** : cette étape consiste à comprendre l’utilisateur en l’observant, en l’interrogeant et en analysant son comportement. L’objectif est d’identifier ses besoins, ses attentes et ses difficultés réelles.
- **Définition du problème (Define)** : elle permet de regrouper les informations collectées afin de formuler un problème clair et centré sur l’utilisateur, souvent exprimé sous forme de question comme : « Comment pourrions-nous améliorer… ? »
- **Idéation (Ideate)** : cette phase consiste à générer un maximum d’idées possibles sans jugement, en utilisant des techniques comme le brainstorming ou le mind mapping afin de stimuler la créativité.
- **Prototype** : elle consiste à créer une version simplifiée de la solution proposée (maquette, interface ou modèle) afin de tester rapidement les idées.
- **Test** : cette dernière étape permet de tester le prototype auprès des utilisateurs, de recueillir leurs retours et d’améliorer la solution en fonction des résultats obtenus.

Le Design Thinking est donc une méthode structurée et flexible qui permet de transformer une idée en solution concrète en mettant toujours l’utilisateur au centre du processus.

# Planification

# Empathie

L'analyse se concentre sur les personnes impliquées dans l'administration :

- L'administrateur veut gérer les données sans erreur et accéder rapidement à chaque module.
- Le freelance veut que son profil, ses liens et ses services soient présentés fidèlement.
- Le responsable des commandes veut retrouver chaque prestation et mettre à jour son statut.

Les besoins, difficultés et opportunités sont détaillés dans [la carte d'empathie](../../docs/analyse/empathie.md).

# Définition du problème

Les informations des freelances, services, catégories et commandes doivent rester cohérentes et faciles à administrer. Sans interface centralisée, les mises à jour sont plus lentes et les relations entre les données risquent d'être incorrectes.

Gestion de Freelances répond à ce besoin avec un espace d'administration PHP/MySQL organisé autour des quatre entités principales.

# Idéation

# Diagramme de cas d'utilisation

```mermaid
flowchart LR
    Admin[Administrateur]
    Admin --> Dashboard[Consulter le dashboard]
    Admin --> Freelances[Gérer les freelances]
    Admin --> Categories[Gérer les catégories]
    Admin --> Services[Gérer les services]
    Admin --> Commandes[Consulter et mettre à jour les commandes]
```

# Conception

# Diagramme de classes

# Maquettes

# Réalisation

# Interfaces

# Chapitre 2 : Conclusion
