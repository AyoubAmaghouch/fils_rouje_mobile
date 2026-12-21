# Carte d'empathie - Gestion de Freelances

Cette analyse se concentre sur le périmètre actuel : l'administration des freelances, des catégories, des services et des commandes.

## 1. Administrateur

| Quadrant | Description |
|---|---|
| **Dit** | « Je veux gérer les informations et les commandes depuis un seul endroit. » |
| **Fait** | Il ajoute et modifie des freelances, organise les services et suit les commandes. |
| **Pense** | Il veut éviter les doublons, les erreurs de saisie et les incohérences entre les entités. |
| **Ressent** | Il est responsable de la qualité des données et veut pouvoir corriger rapidement une erreur. |

**Pains :** navigation compliquée, formulaires peu clairs, suppression accidentelle et difficulté à repérer les commandes à traiter.

**Gains :** tableau de bord synthétique, actions CRUD prévisibles, confirmations et retours explicites après chaque action.

## 2. Freelance

| Quadrant | Description |
|---|---|
| **Dit** | « Je veux que mon profil et mes services soient présentés correctement. » |
| **Fait** | Il fournit ses coordonnées, ses liens professionnels, ses images et les informations de ses prestations à l'administrateur. |
| **Pense** | Il veut que ses compétences, ses prix et ses services soient compréhensibles et à jour. |
| **Ressent** | Il veut être représenté fidèlement et être facilement identifiable. |

**Pains :** informations de profil incomplètes, image incorrecte, tarif obsolète ou service associé à la mauvaise catégorie.

**Gains :** profil à jour, services bien classés et informations cohérentes.

## 3. Responsable des commandes

| Quadrant | Description |
|---|---|
| **Dit** | « Je veux connaître le service concerné et le statut de chaque commande. » |
| **Fait** | Il consulte les commandes, vérifie le service associé et met à jour leur statut. |
| **Pense** | Il veut éviter les commandes oubliées et conserver un historique compréhensible. |
| **Ressent** | Il est rassuré lorsque la liste est claire et que les changements de statut sont visibles. |

**Pains :** statuts ambigus, service difficile à retrouver et informations dispersées.

**Gains :** liste ordonnée, statut lisible et accès direct au service concerné.

## 4. Opportunités pour l'application

- Présenter les volumes principaux sur le dashboard.
- Fournir une navigation directe vers chaque module CRUD.
- Valider les champs et préserver les relations entre les tables.
- Confirmer les suppressions et afficher leur résultat.
- Vérifier les images avant de les enregistrer.
- Afficher clairement les statuts des commandes.

## 5. Conclusion

L'administration doit permettre de gérer les quatre entités de façon cohérente, tout en réduisant les erreurs de saisie et les suppressions accidentelles. Ces hypothèses sont à confirmer auprès des utilisateurs du projet.
