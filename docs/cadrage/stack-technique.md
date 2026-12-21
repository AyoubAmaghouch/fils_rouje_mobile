# Stack technique

## Backend

Laravel (PHP) organise les routes, contrôleurs, validation, authentification et accès aux données.

## Architecture applicative

Architecture en deux couches métier : contrôleurs minces qui délèguent à des classes de service dans `app/Services/`. Les modèles Eloquent définissent les relations avec la base.

## Interface

Blade, HTML5, CSS3, JavaScript et Tailwind CSS pour des vues responsives et accessibles.

## Base de données

MySQL est la cible de déploiement. SQLite est accepté pour un environnement local ou les tests. Les migrations Laravel décrivent le schéma.

## Modélisation et qualité

- Mermaid pour les diagrammes de contexte, cas d'utilisation et classes.
- PHPUnit/Pest selon la configuration Laravel générée.
- Tests Feature et Unit pour les règles métier.
- Git, GitHub CLI (`gh`) et branches par sprint.
- Présentations Markdown avec Marp.
