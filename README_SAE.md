# Portfolio SAE 1.04 — version commentée

## 1. Objectif

Ce projet est un site de présentation personnel réalisé avec le projet Symfony fourni. Il reprend le cahier des charges de la SAE 1.04 « Se présenter sur Internet » et les notions des TP M2 (HTML) et M3 (CSS).


## Architecture du site

```text
Navigateur
   |
   v
PortailController.php  -- associe une adresse à une page
   |
   +--> accueil()      --> portail/accueil.html.twig
   +--> apropos()      --> portail/apropos.html.twig
   +--> cv()           --> portail/cv.html.twig
   +--> portfolio()    --> portail/portfolio.html.twig
   +--> inscription()  --> portail/inscription.html.twig
                            |
                            v
                       base.html.twig
                       (structure commune)
                            |
                            v
                       app.css
                       (mise en forme)
```

Cette architecture reprend les notions notées : le Controller choisit le Template, et `base.html.twig` fournit la base HTML/Twig commune aux pages.

## 2. Pages disponibles

- `/` : accueil en anglais.
- `/apropos` : page « Pour en savoir plus » en français, avec emplacements photo.
- `/cv` : CV en français, avec les rubriques Formations, Expériences professionnelles et Compétences.
- `/portfolio` : E-portfolio de 3 apprentissages critiques (AC13.04 détaillé, AC13.02 et AC13.03 courts).
- `/inscription` : formulaire HTML sans base de données.

## 3. Comprendre les trois éléments Symfony

### `src/Controller/PortailController.php` — Controller
Le contrôleur reçoit une demande pour une adresse (route). La méthode correspondante appelle `render()` pour demander à Symfony d'afficher un template Twig. Le tableau passé à `render()` sert à transmettre une valeur au template, par exemple le titre du CV.

### `templates/base.html.twig` — Base HTML / Twig
C'est le squelette commun des pages : `<!DOCTYPE html>`, `<html>`, `<head>` et `<body>`. Les autres pages utilisent `{% extends 'base.html.twig' %}` pour reprendre cette structure. Le bloc `{% block body %}` est remplacé par le contenu de chaque page.

### `templates/portail/` — Templates
Chaque fichier `.html.twig` contient le contenu d'une page. Le HTML structure les titres, paragraphes, listes, liens, images et formulaires. Twig permet notamment d'afficher une variable avec `{{ title }}` et de générer un lien de route avec `path()`.

### `assets/styles/app.css` — CSS
Le CSS est dans un fichier séparé, relié depuis le `head` de `base.html.twig`. Les classes (`.nom`) permettent de réutiliser les mêmes règles. Flexbox aligne le menu ; Grid organise les colonnes et les emplacements photo ; `@media (max-width: 600px)` adapte la page aux petits écrans.

## 4. Liens avec les TP

### TP M2 — HTML
- Squelette HTML : `doctype`, `lang`, `charset`, `title`.
- Un titre principal `h1` par page, puis des titres `h2` et `h3` dans l'ordre.
- Balises sémantiques : `header`, `nav`, `main`, `section`, `article`, `footer`.
- Liens avec `a` et attribut `href`.
- Images : prévoir un texte `alt` descriptif quand tu remplaces les emplacements par de vraies images.
- Formulaire : chaque `label` est relié à un champ par `for` et `id`; `type="email"` et `required` sont utilisés.
- Le formulaire est uniquement une structure HTML : comme l'indique le TP, il ne traite ni n'enregistre les données.

### TP M3 — CSS
- Feuille de style externe, pas de style écrit directement dans les balises.
- Sélecteurs de balise et de classe.
- Flexbox pour le menu.
- Grid pour les zones photo et les colonnes.
- Images limitées à la largeur de leur conteneur.
- Media query sous 600 px pour l'affichage mobile.

## 5. Comment remplacer les emplacements photo

Dans les templates, cherche les blocs `photo-placeholder`. Remplace le bloc `photo-empty` par une image, par exemple :

```html
<img src="images/ma-photo.jpg" alt="Description précise de la photo">
```

Place les fichiers dans `public/images/`. Utilise tes propres photos ou des images libres de droits et crédite leur auteur/source.

## 6. E-portfolio : contenu à compléter

Le diaporama Portfolio 2026 distingue les trois compétences de première année :
- RT1 — Administrer les réseaux et l'Internet ; niveau 1 : assister l'administrateur du réseau.
- RT2 — Connecter les entreprises et les usagers ; niveau 1 : découvrir les transmissions et la ToIP.
- RT3 — Créer des outils et des applications informatiques pour les R&T ; niveau 1 : s'intégrer dans un service informatique.

Le tableau de portfolio de formation et les documents de preuve ne sont pas inclus dans les fichiers transmis. Les champs « apprentissage critique » et les preuves restent donc à compléter avec tes documents officiels, sans inventer de réalisation.

Le modèle de Gibbs présenté dans le diaporama comporte six étapes : décrire, ressentir, évaluer, analyser, conclure et agir. Les questions affichées dans la page E-portfolio servent de guide pour rédiger une analyse personnelle, à partir d'une situation réellement vécue.

## 7. Formulaire et impression du CV

Le formulaire vérifie côté serveur que le nom, l'adresse e-mail et l'organisme sont renseignés, avec une adresse e-mail valide. Il ne stocke ni n'envoie ces informations ; une session autorise l'accès au CV après validation. Sans formulaire valide, l'accès direct à `/cv` renvoie vers `/inscription`.

Après avoir rempli le formulaire, lancer l'impression du CV (Ctrl+P), puis choisir « Enregistrer au format PDF ». La génération DOCX n'est pas ajoutée : elle nécessiterait un traitement supplémentaire qui n'est pas décrit dans les TP transmis.

## 8. Points à vérifier avant la soutenance

1. Remplacer « Prénom NOM » et les coordonnées par les informations que tu souhaites publier.
2. Compléter les expériences professionnelles sans inventer d'expérience.
3. Ajouter tes photos et leurs crédits.
4. Ajouter les preuves réelles et les apprentissages critiques depuis ton tableau de portfolio.
5. Vérifier les pages sur téléphone.
6. Valider le HTML avec le validateur W3C et le CSS avec le validateur CSS W3C.
7. Publier le projet sur ton dépôt GitHub conformément à la consigne de SAE.

## 9. Installation locale

Le projet utilise Symfony 7.4 et demande PHP 8.2 ou supérieur. Dans le dossier du projet :

Copier le modèle d'environnement puis adapter ses valeurs locales. Sous Windows PowerShell :

```powershell
Copy-Item .env.example .env
```

Sous Linux ou macOS, utiliser `cp .env.example .env`. Le fichier `.env` contient la configuration locale et ne doit pas être publié.

```bash
composer install
symfony server:start
```

Puis ouvrir l'adresse locale indiquée par Symfony CLI. Le site n'utilise pas de base de données pour les pages ajoutées ici.


## 6. Nouveautés de cette version

- 3 AC dans `/portfolio` (plus de niveaux 1/2/3).
- Animation « machine à écrire » (CSS pur) : voir `docs/GUIDE_SOUTENANCE.md` §4.
- Formulaire relié à la page CV ; impression PDF propre (`@media print`).
- `DEFAULT_URI` fourni dans `.env.example` pour configurer l'environnement local.
- **Lire `docs/GUIDE_SOUTENANCE.docx`** : attentes du prof, conformité, code expliqué, modifications en direct.
