# Flux de travail

## Cycle d'une fonctionnalité

1. Clarifier le besoin et ajouter une user story au backlog.
2. Définir critères d'acceptation et dépendances.
3. Créer une branche depuis `sprint0` ou la branche du sprint actif.
4. Écrire les tests correspondant au comportement attendu.
5. Implémenter route, contrôleur mince, service, modèles et vue selon le besoin.
6. Exécuter migrations et tests ciblés.
7. Mettre à jour la documentation concernée.
8. Revoir les changements et fusionner après validation.

## Conventions

- Commits ciblés : `feat:`, `fix:`, `test:`, `docs:`.
- Ne jamais committer `.env`, exports réels ou identifiants client.
- Toute règle métier financière doit être couverte par un test.
- Les opérations multi-enregistrements sont transactionnelles.
