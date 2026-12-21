---
marp: true
theme: default
paginate: true
---

# Bilan du Sprint 0
## Gestion de Freelances
Projet Fil Rouge Mobile — Solicode Tanger

---
## Plan de la présentation
Projet, objectif Sprint 0, périmètre, livrables, conception, stack,
backlog, limites, prochaines étapes.

---
## Le projet en bref
Back-office PHP/MySQL : freelances, catégories, services, commandes,
dashboard et statistiques. Un seul rôle : l'administrateur.

---
## Objectif du Sprint 0
Cadrer, concevoir et préparer : documentation, maquette, backlog,
environnement — avant de coder les CRUD.

---
## Périmètre du MVP
Inclus : dashboard, CRUD freelances/catégories/services, commandes et
statuts, images. Exclus : comptes publics, paiement, messagerie, mobile.

---
## Livrables de cadrage
Note de cadrage, vision produit, personas (Nadia, Yassine, Samira),
carte d'empathie, user flow, UI kit.

---
## Conception de l'expérience
Dashboard avec statistiques, tableaux d'actions, badges de statut,
formulaires validés. Maquette HTML responsive présentée.

---
## Stack technique
PHP 8+ et PDO, MySQL (4 tables), HTML/CSS/JavaScript, XAMPP/Apache,
Git/GitHub, Mermaid pour la modélisation.

---
## Modèle de données
`freelance`, `categorie_service`, `service`, `commande`.
Freelance 1,N service · Catégorie 1,N service · Service 1,N commande.

---
## Backlog et sprints
14 user stories, 6 sprints : fondations, freelances/catégories,
services, commandes/dashboard, recherche/sécurité, finalisation.

---
## Limites à garder visibles
Code existant à pousser dans le dépôt ; installation XAMPP à vérifier
de bout en bout ; statuts de commande à figer avec le PO.

---
## Prochaines étapes
Pousser le code, importer la base, tester, puis Sprint 1 :
CRUD freelances et catégories.

---
## Conclusion
### Une base claire pour construire le MVP sprint après sprint.
