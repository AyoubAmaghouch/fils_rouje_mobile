# Découvrir l'UI Kit — Blog des Lauréats

## 1. Palette de couleurs

- Couleur principale : `bg-blue-600`
- Fond clair : `bg-gray-100`
- Texte principal : `text-gray-900`
- Texte secondaire : `text-gray-500`
- Texte blanc : `text-white`

## 2. Typographie

- Grand titre : `text-4xl font-bold`
- Titre de section : `text-2xl font-semibold`
- Texte normal : `text-base`
- Petit texte : `text-sm`

## 3. Composants principaux

### Header
Contient le logo et le menu de navigation.

Classes : `flex items-center justify-between bg-white shadow-sm`

- Mobile : menu adapté au petit écran.
- Desktop : logo et liens sur une seule ligne.

### Hero Section
Présente le Blog des Lauréats avec un titre, une description et un bouton.

Classes : `text-center py-16 bg-blue-50`

- Mobile : contenu vertical.
- Desktop : contenu plus large et bien espacé.

### Card
Affiche un article avec image, titre, description et catégorie.

Classes : `bg-white rounded-lg shadow-sm border p-4`

- Mobile : une carte par ligne.
- Desktop : plusieurs cartes par ligne.

### Footer
Contient les informations, les liens utiles et le copyright.

Classes : `bg-gray-900 text-white py-8`

- Mobile : informations verticales.
- Desktop : informations organisées en colonnes.

## 4. Responsive

Tailwind utilise :

- `sm:` pour les petits écrans.
- `md:` pour les écrans moyens.
- `lg:` pour les grands écrans.

Exemple : `grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3`

## 5. Conclusion

L'UI Kit permet de garder un design cohérent dans toute l'application. Tailwind CSS facilite le style avec des classes prêtes à utiliser et Preline UI fournit des composants réutilisables.