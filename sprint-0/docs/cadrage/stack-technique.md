# Stack technique — Gestion de Freelances

## 1. Stack retenue
- Backend : PHP 8+ sans framework (pages d'administration, logique CRUD).
- Données : MySQL, 4 tables, clés primaires et étrangères.
- Accès : PDO, requêtes préparées systématiques.
- Frontend : HTML5, CSS3 responsive, JavaScript (confirmations, interactions).
- Serveur local : XAMPP / Apache. Versions : Git + GitHub.
- Modélisation : Mermaid / UML (cas d'utilisation, classes).

## 2. Architecture
Navigateur → pages PHP `admin/` → `includes/` + `config/database.php`
(connexion PDO) → MySQL. Validation côté serveur, échappement à l'affichage,
confirmation avant suppression.

## 3. Base de données du Sprint 0
Base `freelance` créée par `session1/réalisastion/database.sql` :
`freelance`, `categorie_service`, `service`, `commande`.

## 4. Environnement à vérifier
PHP 8+, Apache et MySQL via XAMPP, navigateur récent, Git.
Noter les versions réelles du poste dans le PV de revue après vérification.

## 5. Installation du socle (Sprint 0)
Démarrer XAMPP, importer le SQL dans phpMyAdmin, vérifier
`config/database.php`, ouvrir `admin/` via Apache, contrôler `php -l`.

## 6. Commandes de référence
```powershell
php -l admin/index.php
git status
git branch
```
