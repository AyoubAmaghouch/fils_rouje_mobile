# Procès-Verbal de Sprint Review 0 : Validation Cadrage et Maquette

## 1. Fiche d'Identification de la Séance
- **Sprint évalué :** Sprint 0 — Cadrage, Design Macro et Maquette d'Accueil.
- **Date :** 16/12/2026.
- **Participants :** Product Owner ES-SARRAJ Fouad, Scrum Master Mohammed Yassir Mesbahi, équipe de développement.
- **Sprint Goal rappelé :** valider le cadrage, la stack Laravel 13 / MySQL, le backlog MoSCoW, l'UI Kit et la maquette d'accueil.
- **Modalité :** démonstration des livrables du Sprint 0 au formateur, Product Owner, puis exécution du protocole de test de la maquette.
- **Nombre de testeurs réels pour les 5 tests :** 1 testeur, Mohammed Yassir Mesbahi.
- **Remarques du Product Owner :** aucune remarque consignée lors de la séance.

## 2. Livrables présentés
- Cadrage et stack : [note-cadrage.md](../docs/cadrage/note-cadrage.md) et [stack-technique.md](../docs/cadrage/stack-technique.md) — présentés.
- Empathie, personas et vision : [empathie.md](../docs/analyse/empathie.md), [personas.md](../docs/analyse/personas.md) et [vision-produit.md](../docs/produit/vision-produit.md) — présentés, à partir des 8 interviews du 13/11/2026.
- Product Backlog : [product-backlog.md](../scrum/product-backlog.md) (16 stories, 63 points) — présenté.
- UI Kit, user flow et maquette : [ui-kit.md](../docs/conception/ui-kit.md), [user-flow.md](../docs/conception/user-flow.md), [maquettes-sprint-1.md](../docs/conception/maquettes-sprint-1.md) et [maquettes/index.html](../docs/conception/maquettes/index.html) — présentés.
- Socle technique : application Laravel dans `src/`, route `/hello` vers `HelloWorldController@index` — présentée.
- Feuille d'engagement : [sprint-0.md](./sprint-0.md) — présentée.
- Audit de présence avant la séance : les 13 livrables du Sprint 0 sont présents sur la branche `sprint-0n1`, ainsi que la note de cadrage et la stack technique.

## 3. Démonstration et protocole de test de la maquette
- La démonstration porte sur le prototype [maquettes/index.html](../docs/conception/maquettes/index.html), selon le protocole de [maquettes-sprint-1.md](../docs/conception/maquettes-sprint-1.md).
- Test 1, navigation et Hero : affichage immédiat de la proposition de valeur — réussi.
- Test 2, filtrage réactif par catégorie et par niveau, sans rechargement — réussi.
- Test 3, recherche textuelle (« test technique » puis « Laravel ») — réussi.
- Test 4, modale de lecture rapide : ouverture et fermeture par le bouton « Fermer » et par clic à l'extérieur — réussi.
- Test 5, responsive 375 px : grille 1 colonne et menu hamburger — réussi.
- Résultat global du protocole : 5 tests réussis sur 5, exécutés par 1 testeur réel lors de la Review 0.

## 4. Audit de conformité à la Definition of Done (DoD)
- Présence des 13 livrables du Sprint 0 sur la branche `sprint-0n1` : conforme, vérifié avant la séance.
- Socle Hello World Laravel : conforme au contrôle effectué avant la séance — `php artisan test` passé réellement dans `src/` (3 tests passés, 6 assertions), route `/hello` présente.
- Maquette présentée sans blocage pendant les 5 tests : conforme selon le résultat des tests consignés ci-dessus.
- Product Backlog présenté au Product Owner : conforme, le Product Owner a prononcé la décision ci-dessous sans remarque consignée.
- Format documentaire (UTF-8, liens relatifs) : conforme pour les documents du Sprint 0 relus, sans case à cocher.
- Point de vigilance relevé à l'audit avant la séance : [stack-technique.md](../docs/cadrage/stack-technique.md) dépasse la limite de 150 lignes et [note-cadrage.md](../docs/cadrage/note-cadrage.md) contient des tableaux Markdown — ces deux écarts de format restent à corriger et ne sont pas présentés comme conformes.
- Aucune User Story n'est déclarée acceptée au-delà de la décision prononcée ci-dessous.

## 5. Décision du Product Owner
- **Décision : GO.**
- Le Product Owner ES-SARRAJ Fouad a prononcé un GO lors de la Review 0 du 16/12/2026.
- Le Sprint 1 peut démarrer à la suite de cette décision.
- Les points de vigilance de format notés dans la section 4 restent des corrections à faire, sans remarque du Product Owner consignée lors de la séance.

## Documents associés
- [Feuille d'engagement Sprint 0](./sprint-0.md)
- [Spécification de la maquette](../docs/conception/maquettes-sprint-1.md)
- [Maquette interactive](../docs/conception/maquettes/index.html)
- [Rétrospective 0](./retrospective-0.md)
- [Product Backlog](../scrum/product-backlog.md)