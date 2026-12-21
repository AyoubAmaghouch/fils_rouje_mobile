# Règles de l'agent - Gestion de Freelance

- Traiter le domaine métier comme une application de gestion d'activité freelance : clients, projets, tâches, devis, factures et paiements.
- Respecter Laravel et l'architecture `Controller -> Service -> Model`.
- Garder les contrôleurs minces ; placer les règles métier réutilisables dans `app/Services/`.
- Valider les entrées avec les mécanismes Laravel et protéger les actions avec l'authentification et l'autorisation prévues par le projet.
- Utiliser des migrations réversibles, des relations Eloquent explicites et des contraintes de base de données.
- Éviter les calculs financiers en nombres flottants ; utiliser des colonnes décimales et des règles d'arrondi documentées.
- Ajouter ou mettre à jour des tests Feature/Unit pour les changements métier.
- Ne jamais versionner `.env`, secrets, clés, données client ou exports réels.
- Garder les interfaces Blade responsives et accessibles.
- Mettre à jour la documentation directement concernée.
