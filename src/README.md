# Gestion de Freelance - Application Laravel

Application web pour qu'un freelance puisse gérer ses clients, projets, tâches, devis, factures et paiements.

## Architecture

Les routes appellent des contrôleurs HTTP minces. Les traitements métier sont délégués aux services dans `app/Services/`; Eloquent gère les relations et les migrations.

Chaque ressource privée est associée à un utilisateur. Les montants sont stockés en décimales et les mises à jour de paiements sont transactionnelles.

## Installation locale

```powershell
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
npm install
php artisan migrate
npm run build
php artisan test
```

Le fichier `.env.example` est configuré pour SQLite. Pour MySQL, configurez les variables `DB_*` dans votre fichier `.env` local.

## Lancement

```powershell
php artisan serve
```

Ouvrir `/register` pour créer le compte freelance, puis accéder au dashboard. Les routes privées demandent une session authentifiée.

## Commandes de vérification

```powershell
php artisan route:list
php artisan migrate:status
php artisan test
vendor/bin/pint --dirty --format agent
npm run build
```
