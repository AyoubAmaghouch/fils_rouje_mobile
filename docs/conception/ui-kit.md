# UI Kit — Gestion de Freelances

## 1. Principes
Clarté avant décoration : navigation latérale simple, tableaux lisibles,
actions évidentes, responsive mobile et desktop.

## 2. Tokens
- Couleurs : fond clair `#f6f7fb`, texte `#17202a`, accent bleu `#2563eb`,
  succès `#16a34a`, alerte `#d97706`, danger `#dc2626`.
- Rayons : cartes 12px, boutons 8px. Espacements : multiples de 8px.
- Typographie : pile système, titres gras, texte 16px minimum.

## 3. Composants
Barre latérale, cartes statistiques, tableaux avec actions
(voir/modifier/supprimer), formulaires avec labels et erreurs, badges de
statut commande, boutons primaire/secondaire/danger, messages flash,
état vide illustré par un texte d'action.

## 4. Interactions JavaScript
Confirmation avant suppression, aperçu de l'image choisie,
filtres de liste sans rechargement quand c'est possible.

## 5. Responsive et accessibilité
Tableaux défilants horizontalement sur mobile, cibles tactiles ≥ 40px,
contrastes suffisants, labels associés aux champs, focus visible.

## 6. Correspondance avec le code
La maquette `maquettes/index.html` reprend ces tokens ; les vues Blade de
`src/resources/views/` les réutilisent avec Tailwind CSS v4 et Preline UI.
