---
marp: true
theme: default
size: 16:9
paginate: true
style: |
  section {
    font-family: "Aptos", "Segoe UI", sans-serif;
    background: #f8fafc;
    color: #172033;
    padding: 48px 64px;
  }
  h1, h2 {
    color: #243b6b;
  }
  h1 {
    font-size: 2.4em;
  }
  h2 {
    font-size: 1.8em;
    margin-bottom: 0.7em;
  }
  ul {
    font-size: 1.1em;
    line-height: 1.55;
  }
  section.image-only {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 12px;
    padding: 24px;
  }
  section.image-only img {
    max-width: 96%;
    max-height: 66vh;
    width: auto;
    height: auto;
    object-fit: contain;
  }
  section.split-left {
    display: grid;
    grid-template-columns: 1.25fr 0.75fr;
    grid-template-rows: auto 1fr;
    column-gap: 28px;
    align-items: center;
  }
  section.split-left h2 {
    grid-column: 1 / -1;
    align-self: start;
    margin-bottom: 0.35em;
  }
  section.split-left img {
    max-width: 100%;
    max-height: 76vh;
    width: auto;
    height: auto;
    object-fit: contain;
    justify-self: center;
    background: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 18px rgba(23, 32, 51, 0.12);
  }
  section.split-left ul {
    font-size: 0.8em;
    line-height: 1.5;
    margin: 0;
    padding-left: 1.1em;
  }
  section table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9em;
    margin-top: 0.3em;
  }
  section th, section td {
    border: 1px solid #d7deea;
    padding: 8px 12px;
    text-align: left;
    vertical-align: top;
  }
  section th {
    background: #eef2f8;
    color: #243b6b;
  }
  section.compact ul {
    font-size: 1em;
    line-height: 1.55;
  }
  section.statement blockquote {
    margin: 0.2em 0 0.7em;
    padding: 20px 26px;
    background: #eef2f8;
    border-left: 6px solid #4f46e5;
    border-radius: 8px;
    font-size: 1.15em;
    line-height: 1.5;
    font-weight: 600;
  }
  section.wide-image {
    display: flex;
    flex-direction: column;
  }
  section.wide-image img {
    width: 100%;
    max-height: 50vh;
    object-fit: contain;
  }
  section.wide-image ul {
    font-size: 1em;
    line-height: 1.5;
  }
  section.gallery table {
    border: none;
  }
  section.gallery td {
    border: none;
    text-align: center;
    vertical-align: middle;
    padding: 4px 10px;
  }
  section.gallery img {
    max-width: 100%;
    max-height: 52vh;
    object-fit: contain;
    border-radius: 8px;
    box-shadow: 0 4px 16px rgba(23, 32, 51, 0.14);
  }
  section.gallery.three img {
    max-height: 44vh;
  }
  section.gallery td.caption {
    color: #475569;
    font-size: 0.95em;
  }
  section.title-slide {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-between;
    text-align: center;
    padding: 34px 70px 40px;
    background: linear-gradient(160deg, #f8fafc 0%, #eef2ff 100%);
  }
  section.title-slide .logos {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
  }
  section.title-slide .logos img {
    height: 104px;
    width: auto;
    object-fit: contain;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(36, 59, 107, 0.12);
  }
  section.title-slide .kicker {
    margin: 0 0 10px;
    color: #4f46e5;
    font-size: 0.95em;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
  }
  section.title-slide h1 {
    margin: 0;
    font-size: 3.6em;
    line-height: 1.05;
    letter-spacing: -1px;
  }
  section.title-slide .subtitle {
    margin: 14px 0 0;
    font-size: 1.5em;
    color: #475569;
    font-weight: 500;
  }
  section.title-slide .rule {
    width: 96px;
    height: 5px;
    border-radius: 999px;
    background: #4f46e5;
    margin: 22px auto 0;
  }
  section.title-slide .meta {
    display: flex;
    gap: 64px;
    align-items: flex-start;
    justify-content: center;
    padding: 18px 40px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 8px 24px rgba(36, 59, 107, 0.08);
  }
  section.title-slide .meta p {
    margin: 0;
    font-size: 1.05em;
    line-height: 1.5;
  }
  section.title-slide .meta .meta-label {
    display: block;
    font-size: 0.72em;
    font-weight: 700;
    letter-spacing: 1.6px;
    text-transform: uppercase;
    color: #64748b;
    margin-bottom: 2px;
  }
  section.title-slide .meta strong {
    color: #172033;
    font-size: 1.15em;
  }
  section.sprints .lead {
    margin: 0 0 18px;
    font-size: 1.05em;
    color: #475569;
  }
  section.sprints .sprint-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
    align-items: stretch;
  }
  section.sprints .sprint-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-top: 5px solid #4f46e5;
    border-radius: 12px;
    padding: 20px 22px;
    box-shadow: 0 6px 18px rgba(36, 59, 107, 0.07);
  }
  section.sprints .sprint-num {
    display: inline-block;
    margin-bottom: 6px;
    font-size: 0.78em;
    font-weight: 700;
    letter-spacing: 1.6px;
    text-transform: uppercase;
    color: #4f46e5;
  }
  section.sprints h3 {
    margin: 0 0 10px;
    font-size: 1.2em;
    color: #243b6b;
  }
  section.sprints ul {
    margin: 0;
    padding-left: 1.1em;
    font-size: 0.95em;
    line-height: 1.55;
    color: #334155;
  }
---

<!-- _class: title-slide -->
<!-- _paginate: false -->

<div class="logos">
  <img src="images/ofppt.png" alt="Logo OFPPT" />
  <img src="images/solicode.png" alt="Logo Solicode" />
</div>

<div class="title-block">
  <p class="kicker">Projet fil rouge · Développement Mobile</p>
  <h1>Gestion de Freelances</h1>
  <p class="subtitle">Back-office de gestion des freelances, services et commandes</p>
  <div class="rule"></div>
</div>

<div class="meta">
  <p>
    <span class="meta-label">Réalisé par</span>
    <strong>Ayoub Amaghouch</strong>
  </p>
  <p>
    <span class="meta-label">Encadré par</span>
    <strong>ES-SARRAJ Fouad</strong>
  </p>
</div>

---

## Sommaire

1. Contexte et objectifs du projet
2. Méthodologie : Scrum, 2TUP et Design Thinking
3. Planification et branche fonctionnelle
4. Conception technique : architecture, données et classes
5. Réalisation : maquettes
6. Bilan et perspectives

---

## Introduction

**Gestion de Freelances** est une application d'administration qui centralise les profils des freelances, les catégories de services, les services proposés et le suivi des commandes, avec un tableau de bord et des statistiques.

---

## Contexte du projet

Aujourd'hui, la gestion des freelances et de leurs prestations reste **dispersée et manuelle** :

- Les profils et coordonnées sont éparpillés entre messages, fichiers et tableurs.
- Les services sont difficiles à classer et à retrouver par catégorie.
- Les commandes et leurs statuts sont suivis sans outil dédié, avec un risque d'oubli.
- L'administrateur manque d'une vue d'ensemble sur l'activité.

**Gestion de Freelances** centralise les freelances, les services et les commandes dans un back-office unique, structuré par une base de données relationnelle.

---
<!-- _class: image-only -->

## Scrum

![Méthode Scrum](images/scrum.png)

---
<!-- _class: image-only -->

## Processus 2TUP

![Processus 2TUP](images/2tup.jpg)

---
<!-- _class: image-only -->

## Design Thinking

![Design Thinking](images/design_thinking.jpg)

---

<!-- _class: sprints -->

## Planification

<p class="lead">Le projet est organisé en plusieurs sprints :</p>

<div class="sprint-grid">
  <div class="sprint-card">
    <span class="sprint-num">Sprint 0</span>
    <h3>Fondations</h3>
    <ul>
      <li>Cadrage, personas et carte d'empathie.</li>
      <li>Maquette du dashboard et UI kit.</li>
      <li>Product Backlog : 14 User Stories.</li>
    </ul>
  </div>
  <div class="sprint-card">
    <span class="sprint-num">Sprints 1 et 2</span>
    <h3>Catalogue</h3>
    <ul>
      <li>CRUD freelances et catégories.</li>
      <li>CRUD services liés à un freelance et une catégorie.</li>
      <li>Upload d'images contrôlé.</li>
    </ul>
  </div>
  <div class="sprint-card">
    <span class="sprint-num">Sprints 3 à 5</span>
    <h3>Commandes et finalisation</h3>
    <ul>
      <li>Commandes, statuts et dashboard.</li>
      <li>Recherche, filtres et sécurité.</li>
      <li>Tests, rapport et présentation finale.</li>
    </ul>
  </div>
</div>

---

## Branche fonctionnelle

| Acteur | Besoins | Fonctions principales |
|---|---|---|
| **Administrateur** | Gérer toute la plateforme | Dashboard, CRUD freelances, catégories et services, suivi des commandes |
| **Freelance** | Présenter son offre à jour | Fournit profil, services, tarifs et images à l'administrateur |
| **Client** | Commander une prestation | À l'origine des commandes suivies dans le back-office |

**Périmètre du MVP** · Back-office administrateur complet. L'inscription publique, l'espace client/freelance, la messagerie et le paiement constituent les prochaines itérations.

---

<!-- _class: compact -->

## Carte d'empathie

| Axe | Administrateur | Freelance |
|---|---|---|
| **Pense** | « Où est la dernière commande ? » | « Mon profil doit refléter mon offre. » |
| **Voit** | Des informations dispersées et obsolètes. | Des services parfois mal classés. |
| **Ressent** | Un stress devant une commande oubliée. | Une frustration si ses tarifs sont faux. |
| **Attend** | Tout retrouver au même endroit. | Une mise à jour rapide et exacte. |

---

<!-- _class: compact -->

## Personas

| Persona | Profil | Objectif | Frustration | Besoin principal |
|---|---|---|---|---|
| **Nadia, 29 ans** | Administratrice de la plateforme | Gérer freelances, services et commandes sans rien perdre | Informations dispersées, commandes oubliées | Un back-office centralisé avec dashboard et statuts clairs |
| **Yassine, 27 ans** | Freelance en design graphique | Présenter une offre à jour et recevoir des commandes | Profil et tarifs parfois obsolètes | Des informations exactes, mises à jour rapidement |
| **Samira, 34 ans** | Responsable des commandes | Suivre chaque commande jusqu'à sa livraison | Statuts ambigus, suivi manuel | Un suivi fiable : en attente, en cours, terminée |

**Point commun** · Tous ont besoin d'une information unique, exacte et retrouvable en quelques clics.

---

<!-- _class: statement -->

## Définition du problème

> Comment donner à l'administrateur un endroit unique et fiable pour gérer les freelances, leurs services et les commandes, sans information perdue ni statut ambigu ?

- **Enjeu** · Passer d'une gestion dispersée à un back-office centralisé.
- **Cible** · Un parcours simple, clair et responsive pour l'administration.
- **Résultat attendu** · Des profils à jour, des services bien classés et des commandes suivies.

---

<!-- _class: compact -->

## Idéation

**Solutions explorées**

- Tableau de bord avec statistiques des quatre entités.
- CRUD complet : freelances, catégories, services, commandes.
- Chaque service rattaché à un freelance et à une catégorie.
- Badges de statut pour suivre les commandes en un coup d'œil.
- Upload et gestion des images des freelances et des services.
- Recherche et filtres dans les listes.

**Priorisation** · MVP : dashboard, CRUD et statuts de commande. Évolutions : espace client et freelance, avis, paiement en ligne et application mobile.

---

<!-- _class: wide-image -->

## Diagramme de cas d'utilisation

![Diagramme de cas d'utilisation](images/diagramme-cas-utilisation.png)

- **Administrateur** · consulter le dashboard
- **Administrateur** · gérer les freelances, les catégories et les services
- **Administrateur** · consulter les commandes et changer leur statut

---

## Stack technologique

- **Backend** · PHP 8.5 · Laravel 13 · pages HTML et réponses JSON
- **Base de données** · MySQL 8.0 · données relationnelles du projet
- **Frontend** · Tailwind CSS v4 · Preline UI · interface responsive
- **Interactions** · Alpine.js · menus, filtres et recherche rapide
- **Sécurité** · Laravel · Sanctum · Policies · Gates · enum `UserRole`
- **Tests et versions** · PHPUnit · Git

---

## Prototype Gestion de Freelances

- **Freelances** · Profil, coordonnées, photo et liens sociaux
- **Catégories de services** · Référentiel d'organisation du catalogue
- **Services** · Titre, description, prix, image, freelance et catégorie
- **Commandes** · Consultation, montant, date et changement de statut
- **Tableau de bord** · Statistiques et dernières commandes

---

## Relations des données

- **Freelance** → propose plusieurs services
- **Catégorie de service** → regroupe plusieurs services
- **Service** → reçoit plusieurs commandes

---

## Structure technique

- **Administration** · `src/routes/` et `src/app/Http/Controllers/`
- **Interface** · `src/resources/views/` (vues Blade)
- **Configuration** · `src/.env` (connexion MySQL)
- **Données** · migrations Laravel dans `src/database/migrations/`

---

<!-- _class: split-left -->

## Diagramme de classes

![Diagramme de classes](images/diagramme-classes.png)

- **FREELANCE** · profil, coordonnées, photo, liens sociaux
- **CATEGORIE_SERVICE** · classement du catalogue
- **SERVICE** · prestation liée à un freelance et une catégorie
- **COMMANDE** · date, montant et statut de suivi

---

<!-- _class: gallery -->

## Maquettes

| Tableau de bord | Espace administrateur |
|---|---|
| ![Dashboard Gestion de Freelances](images/capture-dashboard.png) | ![Connexion administrateur](images/capture-connexion.png) |
| Dashboard responsive · statistiques et dernières commandes | Connexion sécurisée · accès réservé à l'administrateur |

---

<!-- _class: gallery three -->

## Interfaces

| Gestion des freelances | Formulaire de service | Suivi des commandes |
|---|---|---|
| ![Liste des freelances](images/capture-freelances.png) | ![Formulaire de service](images/capture-formulaire.png) | ![Liste des commandes](images/capture-commandes.png) |
| Profils, rôles, villes et nombre de services | Création et modification · freelance, catégorie, prix et image | Statuts visibles · en attente, en cours, terminée |

---

## Conclusion

- **Sprint 0 terminé** · Cadrage, personas, maquette, backlog de 14 User Stories et rapport en 19 chapitres.
- **Architecture maîtrisée** · Laravel 13, MySQL 8.0, sécurité native, Sanctum et interface responsive.
- **Compétences mobilisées** · Analyse des besoins, UML, développement web, Git et méthodes agiles.
- **Perspectives** · Terminer les CRUD sprint par sprint, puis espace client/freelance et paiement.

**Merci de votre attention.**
