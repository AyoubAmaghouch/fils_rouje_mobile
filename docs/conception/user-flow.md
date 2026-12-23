# User Flow — Gestion de Freelances

## 1. Arrivée sur le dashboard (Administrateur)
Ouverture de `admin/` → statistiques (freelances, catégories, services,
commandes) → accès rapide aux listes et aux dernières commandes.

## 2. Gérer un freelance
Liste des freelances → Ajouter / Modifier → formulaire validé (identité,
coordonnées, image, liens sociaux) → enregistrement Laravel/MySQL → retour liste
avec message de confirmation. Suppression : confirmation, contrôle des
services liés.

## 3. Gérer catégories et services
Catégorie créée d'abord, puis service rattaché à un freelance **et** à une
catégorie (titre, description, prix, image). Sans freelance ou catégorie,
le service ne peut pas être enregistré.

## 4. Suivre une commande
Liste des commandes → ouvrir le détail (service, date, montant) →
changer le statut → badge mis à jour dans la liste et le dashboard.

## 5. Recherche et filtres (Sprint 4)
Mot-clé ou filtre par catégorie/statut → liste réduite → état vide explicite
si aucun résultat.

## 6. États et cas limites
Formulaire invalide (erreurs affichées), image refusée (type/taille),
suppression bloquée par des liens, liste vide, base inaccessible
(message clair, pas d'erreur SQL brute affichée).
