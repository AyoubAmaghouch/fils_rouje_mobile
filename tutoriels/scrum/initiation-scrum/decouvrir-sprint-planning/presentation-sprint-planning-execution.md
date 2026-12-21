---
marp: true
theme: default
paginate: true
size: 16:9
title: Planifier et piloter un Sprint
---

# Planifier et piloter un Sprint

### Sprint Planning · Sprint Backlog · Kanban · Daily Scrum

**Projet : Gestion de Véhicules V2**

M5 · C.351 · Scrum

---

## 1. Sprint Goal & Sprint Planning

Le Sprint Planning permet à l'équipe de définir l'objectif du Sprint et de sélectionner les User Stories à réaliser.

**Sprint Goal :**

> Permettre à l'utilisateur d'ajouter un véhicule et de consulter les véhicules enregistrés.

---

## 2. Sprint Backlog

| User Story | Story Points |
|---|---:|
| Ajouter un véhicule | 5 |
| Consulter les véhicules | 2 |
| **Total** | **7 SP** |

Le Sprint Backlog regroupe les User Stories sélectionnées et le plan de réalisation.

---

## 3. Découpage en micro-tâches

Chaque User Story est découpée en tâches techniques courtes de **1 à 3 heures**.

| Micro-tâche | Durée |
|---|---:|
| Créer le formulaire | 2h |
| Valider les données | 1h |
| Développer le traitement PHP | 3h |
| Enregistrer en base de données | 2h |

---

## 4. Management visuel : Kanban

| À faire | En cours | À tester | Terminé |
|---|---|---|---|
| Validation | Traitement PHP | Formulaire | Interface liste |
| Enregistrement DB | | | |

**WIP Limit :** Maximum 2 tâches en cours simultanément.

---

## 5. Daily Scrum & Obstacles

Le Daily Scrum est une réunion quotidienne de **15 minutes maximum**.

### Les 3 questions

- Qu'ai-je fait hier ?
- Que vais-je faire aujourd'hui ?
- Quels sont les obstacles ?

**Exemple de blocage :** problème de connexion à MySQL.

L'équipe identifie l'obstacle et organise une aide technique après la réunion.

---

# Conclusion

**Sprint Goal → Sprint Backlog → Micro-tâches → Kanban → Daily Scrum**

Une bonne planification et un suivi quotidien permettent à l'équipe de travailler efficacement, de maintenir la transparence et de résoudre rapidement les obstacles.