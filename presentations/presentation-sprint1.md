---
marp: true
theme: gaia
paginate: true
header: "Gestion de Freelances - Sprint 1"
footer: "Projet d'administration PHP/MySQL"
---

# Sprint 1
## Modules d'administration

Gestion de Freelances

---

## Objectif

Valider les opérations d'administration sur les freelances, catégories, services et commandes.

---

## Stack technique

- PHP 8
- MySQL et PDO
- HTML5 et CSS3
- JavaScript pour les interactions nécessaires

---

## Modèle de données

- Freelance 1,N Service
- Catégorie 1,N Service
- Service 1,N Commande

---

## Parcours administrateur

1. Consulter le dashboard.
2. Créer ou modifier un freelance.
3. Associer un service à une catégorie et un freelance.
4. Mettre à jour le statut d'une commande.

---

## Qualité

- Requêtes PDO préparées.
- Validation des formulaires.
- Échappement des données affichées.
- Vérification des images.
- Vérification PHP avec `php -l`.

---

## Démonstration

Présenter les pages CRUD et vérifier les relations de la base `freelance`.
