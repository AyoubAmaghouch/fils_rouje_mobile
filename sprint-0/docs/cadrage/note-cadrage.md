# Note de cadrage — Gestion de Freelances

## 1. Problème
Les profils des freelances, leurs services et les commandes sont dispersés
(messages, tableurs, fichiers). Résultat : informations obsolètes, services
mal classés et commandes difficiles à suivre.

## 2. Réponse apportée par le produit
Un back-office PHP/MySQL unique : dashboard, CRUD freelances, catégories et
services, consultation des commandes et changement de statut.

## 3. Acteurs
- **Administrateur** : seul utilisateur connecté du MVP.
- **Freelance** : fournit ses informations, ne se connecte pas.
- **Client** : à l'origine des commandes, pas d'espace dédié au MVP.
- **Formateur / Product Owner** : valide le périmètre et les sprints.

## 4. Périmètre du MVP
### Inclus
Dashboard et statistiques ; CRUD freelances, catégories, services ;
commandes (lecture + statut) ; images et liens sociaux ; upload contrôlé.
### Exclus du MVP
Inscription publique, espace client/freelance, messagerie, paiement,
marketplace publique, application mobile séparée.

## 5. Modèle de données (résumé)
4 tables : `freelance`, `categorie_service`, `service`, `commande`.
Relations : freelance 1,N service ; catégorie 1,N service ;
service 1,N commande.

## 6. Contraintes
PHP 8+, MySQL, PDO et requêtes préparées, HTML5/CSS3/JavaScript,
XAMPP/Apache en local, pas de framework PHP au Sprint 0, interface responsive.

## 7. Planning prévisionnel
6 sprints (voir README section 10 et `scrum/product-backlog.md`) :
fondations, freelances/catégories, services, commandes/dashboard,
recherche/sécurité, tests/polish.

## 8. Risques et limites
Code existant non encore poussé dans le dépôt ; suppression d'entités liées ;
uploads non contrôlés ; statuts de commande à définir précisément avec le PO.

## 9. Critère de sortie du Sprint 0
Documentation complète et cohérente, maquette du dashboard présentable,
backlog priorisé, environnement XAMPP vérifié et code présent dans le dépôt.
