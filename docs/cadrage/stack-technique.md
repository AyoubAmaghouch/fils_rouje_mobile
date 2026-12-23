# Justification de la stack technique - Gestion de Freelances

## 1. Backend : PHP 8

PHP 8 est utilisé pour l'administration. Les opérations CRUD sont organisées dans des pages PHP simples et adaptées à un projet étudiant.

## 2. Base de données : MySQL

MySQL est utilisé pour stocker les freelances, catégories, services et commandes. Les clés primaires et étrangères assurent l'intégrité des relations.

## 3. Accès aux données : PDO

PDO permet une connexion sécurisée à MySQL. Toutes les données reçues des formulaires sont utilisées dans des requêtes préparées.

## 4. Frontend : HTML5, CSS3 et JavaScript

HTML5 structure les pages, CSS3 crée une interface responsive et JavaScript gère les interactions simples comme les confirmations de suppression.

## 5. Modélisation

Les relations du système sont représentées avec des diagrammes Mermaid ou UML :

- Freelance 1,N Service.
- Catégorie 1,N Service.
- Service 1,N Commande.

## 6. Qualité et sécurité

- Validation des champs obligatoires.
- Échappement des données affichées.
- Requêtes préparées.
- Vérification des images uploadées.
- `php -l` pour vérifier la syntaxe PHP.
- Confirmation avant suppression.

## 7. Environnement

- Windows ou XAMPP.
- Apache.
- PHP 8.
- MySQL.
- Git et GitHub.
