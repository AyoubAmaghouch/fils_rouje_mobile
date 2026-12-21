# Product Backlog - Gestion de Freelance

## Epics

1. Référentiel clients.
2. Pilotage des projets, missions et tâches.
3. Cycle commercial des devis.
4. Facturation et suivi des paiements.
5. Tableau de bord et rappels.

## User stories priorisées

### Must Have

- **US-01 - Clients :** En tant que freelance, je veux créer, consulter, modifier et archiver mes clients afin de retrouver leurs coordonnées et l'historique associé.
- **US-02 - Projets :** En tant que freelance, je veux créer un projet lié à un client avec dates, description et statut afin de suivre une mission.
- **US-03 - Tâches :** En tant que freelance, je veux créer des tâches liées à un projet avec échéance et statut afin d'organiser mon travail.
- **US-04 - Devis :** En tant que freelance, je veux préparer un devis avec lignes, quantités, prix et statut afin de formaliser une proposition.
- **US-05 - Factures :** En tant que freelance, je veux émettre une facture rattachée à un client et à un projet afin de suivre les montants dus.
- **US-06 - Paiements :** En tant que freelance, je veux enregistrer des paiements partiels ou complets afin de connaître le solde de chaque facture.
- **US-07 - Dashboard :** En tant que freelance, je veux voir les tâches proches, devis en attente et factures impayées afin de prioriser mes actions.

### Should Have

- **US-08 - Recherche :** En tant que freelance, je veux filtrer mes clients et projets afin de retrouver rapidement un dossier.
- **US-09 - Documents :** En tant que freelance, je veux télécharger ou imprimer un devis ou une facture afin de le transmettre au client.
- **US-10 - Rappels :** En tant que freelance, je veux repérer les échéances dépassées afin de réagir rapidement.

## Critères transversaux

- Chaque ressource appartient au freelance authentifié.
- Les données monétaires ont une précision décimale explicite et une devise définie.
- Le total payé ne peut pas dépasser le montant de la facture sans règle métier explicite.
- Les états suivent des transitions autorisées.
- Les suppressions de documents financiers doivent préserver l'historique, généralement par archivage.
