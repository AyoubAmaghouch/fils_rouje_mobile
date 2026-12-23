# UI Kit & Design System : Blog des Lauréats

Le Design System utilise Tailwind CSS et les composants Preline UI, pour un style papier chaleureux et distinct.
Il est appliqué dans la maquette [maquettes/index.html](./maquettes/index.html).

## 1. Palette chromatique
- Fond de page : papier stone #FAF7F2 en clair, stone-900 en sombre.
- Couleur primaire : teal-700 (#0F766E) pour les titres actifs, les onglets actifs, les marques d'auteur et les bordures d'accent.
- Couleur d'action : orange-600 (#EA580C) pour les boutons d'appel à l'action, survol orange-700.
- Catégories de la maquette :
  - Carrière & Tests techniques : orange-600, texte orange-700.
  - Laravel & Développement : teal-700, texte teal-700.
  - Organisation & Méthodologie : rose-600, texte rose-700.
  - Insertion & Parcours : lime-700, texte lime-700.
- Niveaux de la maquette (US-03) : libellés neutres en stone, avec le texte du niveau (Débutant, Intermédiaire, Avancé).
- Neutres :
  - Fond des cartes : white (#ffffff).
  - Bordures : stone-200 (#e7e5e4).
  - Titres : stone-900 (#1c1917).
  - Textes secondaires : stone-600 (#57534e).
  - Métadonnées : stone-400 (#a8a29e).
- Mode sombre (US-16, Could) : fond stone-900, cartes stone-800, bordures stone-700, texte stone-100, texte secondaire stone-400.

## 2. Échelle typographique
- Titres : police serif (font-serif) pour le titre principal, les titres de cartes et le titre de la modale.
- Corps : police sans-serif système (font-sans) pour les paragraphes, la navigation et les formulaires.
- text-4xl ou text-5xl (36 ou 48px, serif, font-bold) : titre principal de la Hero Section.
- text-2xl (24px, serif, font-bold) : titres de sections majeures, par exemple « Derniers articles publiés ».
- text-lg (18px, serif, font-bold) : titres des cartes d'articles.
- text-base (16px, font-normal) : corps de texte et paragraphes descriptifs.
- text-sm (14px, font-medium) : navigation, boutons et formulaires.
- text-xs (12px, font-semibold, uppercase, tracking-wide) : libellés de catégories, onglets et métadonnées.

## 3. Rayons et ombres
- rounded-none : logo, blocs de couleur des cartes, marques d'auteur carrées, bouton « Espace Lauréat ».
- rounded-md (6px) : boutons, champs de formulaire, cartes d'articles, modale et encadrés.
- Aucun arrondi large : pas de coins très arrondis, pas d'avatars circulaires.
- shadow-sm : cartes au repos.
- shadow-md : élévation au survol des cartes (hover:shadow-md transition).

## 4. Composants réutilisables
- Bouton primaire : fond orange-600, texte blanc, texte sm, font-semibold, uppercase, tracking-wide, rounded-md, survol orange-700, focus avec anneau teal-600. Usage : « Explorer les articles », « Réinitialiser les filtres ».
- Bouton secondaire : bordure stone-300, fond blanc, texte stone-700, rounded-md, survol stone-100. Usage : annulation, fermeture de la modale.
- Bouton discret (ghost) : texte stone-600, survol texte teal-700 et fond stone-100, rounded-md. Usage : navigation secondaire, retour.
- Onglet de catégorie actif : texte teal-700, bordure inférieure teal-700 de 2px, texte xs, uppercase, tracking-wide.
- Onglet de catégorie inactif : texte stone-500, bordure inférieure transparente, survol texte stone-800.
- Contrôle segmenté de niveau : bordure stone-300, rounded-md, segment actif fond teal-700 et texte blanc, segments inactifs fond blanc et texte stone-600.
- Libellé de catégorie d'article : texte de la couleur de la catégorie, uppercase, tracking-wide, sans pastille.
- Libellé de niveau : texte stone-500, uppercase, tracking-wide, texte xs.
- Barre de recherche : pleine largeur, fond blanc, bordure stone-300, rounded-md, texte sm, focus avec anneau teal-600, icône loupe à gauche.
- Carte d'article horizontale : fond blanc, bordure stone-200, rounded-md, ombre sm, survol ombre md.
- Carte d'article, structure : bloc de couleur à gauche avec un grand numéro serif et le libellé de catégorie, contenu à droite avec libellés, titre serif, extrait, pied avec marque d'auteur carrée et flèche orange.
- Marque d'auteur : carré teal-700, initiale blanche, rounded-none.
- Modale : fond blanc, rounded-md, bordure gauche teal-700 de 4px, titre serif, extrait dans un encadré stone-100.

## 5. Mise en page et navigation
- Barre de navigation : fond papier, bordure inférieure stone-200, sticky top-0, z-40, fond semi-transparent flouté.
- Barre de navigation, disposition : logo carré teal à gauche, liens au centre, bouton mode sombre et bouton « Espace Lauréat » orange à droite, bouton hamburger sur mobile. La recherche n'est pas dans la barre : elle est dans la section des filtres.
- Hero : alignée à gauche, deux colonnes sur desktop (texte à gauche, carte « Comment ça marche » à droite).
- Pied de page : fond clair stone-100, bordure supérieure teal-700 de 4px, 3 colonnes (démarche, thématiques, cadre institutionnel et encadrement).

## 6. Règles d'accessibilité (WCAG AA)
- Contraste minimal : ratio supérieur à 4.5:1 pour les textes normaux face à leur arrière-plan.
- Indicateur de focus visible sur chaque élément interactif (anneau teal-600).
- Boutons avec icône seule : étiquette textuelle masquée (aria-label ou sr-only).
- La maquette ne doit pas présenter d'erreur console.

## Documents associés
- [Maquette interactive](./maquettes/index.html)
- [Spécification de la maquette](./maquettes-sprint-1.md)
- [User Flow](./user-flow.md)