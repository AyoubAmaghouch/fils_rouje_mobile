---
marp: true
theme: default
paginate: true
---

# GESTION DE FREELANCES
## Présentation finale du projet

---
## SOMMAIRE
Introduction · Méthodologie · Branche fonctionnelle ·
Branche technique · Conception · Réalisation · Conclusion

---
## 01 · INTRODUCTION
### Le constat
Profils, services et commandes dispersés : erreurs et pertes d'information.
### La réponse
Un back-office unique PHP/MySQL avec dashboard.

---
## Objectifs du projet
Centraliser les freelances, organiser les services par catégorie,
suivre les commandes et leurs statuts.

---
## Périmètre du MVP
CRUD freelances, catégories, services ; commandes ; statistiques.
Hors périmètre : paiement, messagerie, comptes publics, mobile.

---
## 02 · MÉTHODOLOGIE DE TRAVAIL
Scrum : backlog priorisé, sprints incrémentaux, revue et rétrospective.
Design Thinking : empathie, personas, définition, idéation, maquette.

---
## 03 · BRANCHE FONCTIONNELLE
Acteur principal : l'administrateur. Parcours : dashboard → CRUD →
commandes → changement de statut.

---
## Règles métier importantes
Un service exige un freelance et une catégorie ; suppression contrôlée
si des liens existent ; upload image vérifié ; statut toujours visible.

---
## 04 · BRANCHE TECHNIQUE
PHP 8+ / PDO, MySQL 4 tables, HTML/CSS/JS responsive, XAMPP, Git.
Requêtes préparées et validation serveur partout.

---
## 05 · CONCEPTION
Diagramme de cas d'utilisation et diagramme de classes (Mermaid) :
freelance, catégorie, service, commande et leurs relations.

---
## 06 · RÉALISATION
Sprint par sprint : fondations, CRUD, commandes, dashboard,
recherche, tests et polish.

---
## Conclusion
### Un outil d'administration simple, cohérent et extensible.
