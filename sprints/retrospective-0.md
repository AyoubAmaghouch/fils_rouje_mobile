# Rétrospective de Sprint 0 : Cadrage, Design Macro et Maquette

## 1. Fiche d'Identification de la Cérémonie
- **Sprint évalué :** Sprint 0 — Cadrage, Design Macro et Maquette d'Accueil.
- **Date :** 16/12/2026, à la suite de la Review 0 du même jour.
- **Participants :** Scrum Master Mohammed Yassir Mesbahi et équipe de développement.
- **Cadre :** inspection constructive et bienveillante, orientée amélioration continue.
- **Décision liée :** GO prononcé par le Product Owner ES-SARRAJ Fouad lors de la Review 0 — voir [pv-review-0.md](./pv-review-0.md).

## 2. Bilan réflexif (les 4 piliers)
- **Ce qui a bien fonctionné :** les 13 livrables du Sprint 0 ont été produits et présentés — cadrage, empathie et personas à partir des 8 interviews du 13/11/2026, vision produit, backlog de 16 stories et 63 points, UI Kit, user flow et maquette interactive.
- **Ce qui a bien fonctionné :** la maquette a passé les 5 tests du protocole lors de la Review 0 (navigation et Hero, filtrage, recherche, modale, responsive 375 px), exécutés par 1 testeur réel.
- **Ce qui a bien fonctionné :** le socle technique dans `src/` a été vérifié avant la séance par `php artisan test` (3 tests passés, 6 assertions) et la route `/hello` répond via `HelloWorldController@index`.
- **Ce qui a ralenti ou posé difficulté :** des écarts de format ont été relevés à l'audit avant la séance — [stack-technique.md](../docs/cadrage/stack-technique.md) dépasse 150 lignes et [note-cadrage.md](../docs/cadrage/note-cadrage.md) contient des tableaux Markdown, contrairement au format demandé pour les documents du projet.
- **Ce qui a ralenti ou posé difficulté :** le sens de US-05 (filtrer par ancienneté de l'article, en lien avec Yasmine) reste non confirmé et le guide d'entretien du 13/11/2026 est toujours manquant — voir [product-backlog.md](../scrum/product-backlog.md).
- **Ce que nous avons appris :** vérifier le format (nombre de lignes, absence de tableau et de case à cocher) fait partie de la Definition of Done et doit être contrôlé avant la Review, pas découvert à l'audit.
- **Ce que nous avons appris :** un test réel vaut mieux qu'une affirmation — la Review 0 n'a été consignée qu'après la démonstration, les 5 tests exécutés et la décision GO prononcée par le Product Owner.
- **Opportunités d'amélioration :** appliquer dès la première story du Sprint 1 la règle Test-First déjà prévue dans [sprint-0.md](./sprint-0.md) : un test fonctionnel par route créée, avant toute validation.
- **Opportunités d'amélioration :** intégrer le contrôle de build et de rendu mobile à chaque validation de story, pour éviter les corrections après coup.

## 3. Plan d'actions d'amélioration continue (pour le Sprint 1)
- Action 1 : appliquer le Test-First pour chaque route du Sprint 1 — écrire un test fonctionnel Laravel par route créée et ne valider la User Story que si `php artisan test` passe sans erreur.
  - Responsable : Mohammed Yassir Mesbahi.
  - Critère de mesure : pour chaque story validée du Sprint 1, la suite `php artisan test` est au vert (au minimum le niveau actuel de 3 tests passés, 6 assertions, augmenté des nouveaux tests) et la route concernée est couverte par son test.
- Action 2 : avant de valider chaque story du Sprint 1, lancer `npm run build` et contrôler le rendu sur mobile (375 px) et sur desktop, sans erreur bloquante.
  - Responsable : Mohammed Yassir Mesbahi.
  - Critère de mesure : pour chaque story validée, le build se termine sans erreur et le contrôle mobile/desktop est effectué et noté avant la validation.

## 4. Règles d'équipe actées
- Respecter l'ordre chronologique Scrum (Delivery + Discovery S+1 en fin de sprint).
- Architecture 2 couches stricte : isoler la logique métier dans des classes Service et garder les contrôleurs HTTP courts.
- Approche Test-First : écrire un test fonctionnel Laravel pour chaque route créée, avant toute validation de User Story.
- Exécuter `php artisan test` et `npm run build` avant toute validation de User Story.
- Commits atomiques clairs : associer un commit conventionnel (`feat:`, `docs:`, `test:`) à chaque étape validée.
- Ne présenter comme faits que les besoins tracés vers les interviews réelles ; marquer tout le reste [À CONFIRMER].

## Documents associés
- [Feuille d'engagement Sprint 0](./sprint-0.md)
- [Procès-verbal de Review 0](./pv-review-0.md)
- [Product Backlog](../scrum/product-backlog.md)