# Definition of Done

Une fonctionnalité est terminée lorsque :

- Le comportement répond à une user story du backlog.
- La validation et l'autorisation sont prises en compte.
- Les règles métier sont implémentées dans un service lorsque cela est pertinent.
- Les changements de schéma sont couverts par des migrations réversibles.
- Les montants utilisent une précision décimale cohérente.
- Des tests automatisés couvrent le parcours nominal et les cas limites.
- Les vues Blade sont responsives et accessibles.
- Aucun secret, donnée client réelle ou fichier `.env` n'est ajouté au dépôt.
- La documentation directement concernée est mise à jour.
- `php artisan test` et les vérifications de code configurées passent.
