# Gestion de Freelance

## 1. Description du projet

Gestion de Freelance est une application web destinée aux freelances indépendants. Elle centralise la gestion des clients, projets ou missions, tâches, devis, factures et paiements.

## 2. Contexte et Objectifs

Le projet est réalisé dans le cadre de la promotion Niveau 3 Développement Web et Mobile à Solicode Tanger, selon une démarche pédagogique par imitation.

L'objectif est d'aider un freelance à suivre son activité depuis un espace unique : connaître ses clients, planifier son travail, préparer ses devis, émettre ses factures et suivre les paiements.

## 3. Stack technique et Architecture

- **Backend :** Laravel (PHP).
- **Architecture :** contrôleur mince → classe Service dans `app/Services/`.
- **Frontend :** Blade responsive, HTML5, CSS3, JavaScript et Tailwind CSS.
- **Base de données :** MySQL, SQLite pour le développement local.
- **Modélisation :** diagrammes Mermaid de contexte, cas d'utilisation et classes.
- **Outils :** Git, GitHub CLI (`gh`) et présentations Marp.

## 4. Organisation des dossiers

- [.agents/](./.agents/) : règles permanentes de l'agent IA.
- [docs/](./docs/) : cadrage, analyse, architecture et conception.
- [flux-travail/](./flux-travail/) : processus et étapes de travail.
- [issues/](./issues/) : tâches et user stories.
- [presentations/](./presentations/) : présentations du projet et des sprints.
- [rapport/](./rapport/) : rapport modulaire et chapitres.
- [scrum/](./scrum/) : Product Backlog.
- [sprints/](./sprints/) : planification et suivi des sprints.
- [src/](./src/) : application Laravel.
- [tutoriels/](./tutoriels/) : tutoriels Design Thinking, Scrum et réalisation.

## 5. Méthodologie de développement

- **Agile / Scrum :** travail organisé en sprints avec un backlog priorisé.
- **Design Thinking :** analyse des besoins du freelance et de ses clients.
- **2TUP :** séparation de l'analyse fonctionnelle et de la conception technique.
- **UML :** modélisation des parcours et relations avec Mermaid.
- **Qualité :** tests automatisés avant livraison et contrôles lors des revues.

## 6. Démarrage rapide

### Prérequis

- PHP et Composer.
- Node.js et npm.
- Git.
- MySQL ou SQLite.

### Installation

```powershell
cd src
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
npm install
php artisan migrate
php artisan test
```

### Lancement

Créez d'abord votre compte depuis `/register`, puis connectez-vous.

```powershell
cd src
php artisan serve
```

Pour compiler les assets, exécuter `npm run build` depuis `src/`.
