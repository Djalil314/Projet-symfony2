---
title: "Guide de soutenance — SAE 1.04 « Se présenter sur Internet »"
subtitle: "BENTOUMI Djalil — BUT 1 R&T — Soutenance de 10 minutes"
lang: fr
---

# 1. Ce que le professeur attend (source : PowerPoint SAE 1.04)

**Format** : présentation orale de **10 minutes**. Vous devez le convaincre de vous embaucher **et** montrer de fortes compétences.

**Trois notes** : SAE 1.04 /20 (développement web avec Symfony), SAE 2.Portfolio /20 (auto-évaluation, preuves, analyses réflexives), R1.12 PPP /5.

## À ne PAS oublier à l'oral

| # | Exigence du prof | Où c'est dans le site / quoi dire |
|---|---|---|
| 1 | **Ouvrir le projet depuis GitHub sur le PC fixe de l'IUT** | Voir §5 : `git clone`, `composer install`, lancer le serveur. À répéter avant. |
| 2 | **Se présenter** ; accueil et container **en anglais**, autres pages **en français** | Accueil (`/`) = anglais. Les autres pages = français. |
| 3 | **Portfolio** : justifier compétences et auto-évaluations avec **preuves** et **analyses réflexives** | Page `/portfolio` : 3 AC, 6 étapes de Gibbs, auto-évaluation /4. |
| 4 | **Démonstration commentée du projet Symfony** (`src`, `templates`…) | Voir §3 : Controller → Template → Base. |
| 5 | **Démonstration de votre aptitude à modifier le site** | Voir §6 : 5 modifications à savoir faire en direct. |
| 6 | **Dépôt du repository GitHub sur Moodle** | Déposer le lien du dépôt avant la date limite. |
| 7 | Gérer son temps | Voir le déroulé conseillé §2. |

## Conformité au cahier des charges (vérifiée)

| Exigence | État |
|---|---|
| Architecture du site définie (draw.io, PowerPoint…) | Fait : `docs/plan-du-site.png` et `public/images/Portfolio/architecture.png` |
| Projet Symfony | Fait (testé : les 5 pages répondent) |
| Bootswatch (thème Flatly) | Fait : lien dans `base.html.twig` + classes `card`, `btn`, `container` |
| Accueil : NOM Prénom, groupe TP, phrase de présentation | Fait : BENTOUMI Djalil, groupe A1 (**à vérifier**) |
| Container « Pour en savoir plus » vers une page de photos | Fait : card Bootswatch → `/apropos` ; **photos à ajouter** |
| CV : en-tête avec poste visé + Formations / Expériences professionnelles / Compétences | Fait ; **coordonnées et expériences à compléter** |
| E-portfolio avec preuves et analyses réflexives | Fait pour 3 AC ; **textes « À compléter » à écrire** |
| Pied de page sur toutes les pages (protection contre la copie) | Fait (dans `base.html.twig`) |
| Dépôt GitHub | **À faire par vous** (§5) |
| Formulaire sans base de données, impression CV en PDF | Fait : formulaire → page CV → Ctrl+P → PDF. DOCX non fait (« et/ou » : le PDF suffit). |
| Initiative / se démarquer | Fait : animation « machine à écrire » (§4) |
| Images libres de droits, créditées | À respecter pour vos photos |

# 2. Déroulé conseillé (10 minutes)

1. **0:00 – 0:30** : ouvrir le projet depuis GitHub, lancer le site.
2. **0:30 – 2:00** : accueil en anglais : se présenter, montrer l'animation, le container « For more information », la page photos.
3. **2:00 – 3:30** : CV en français : poste visé, formations, compétences ; formulaire → CV → PDF.
4. **3:30 – 6:00** : E-portfolio : AC13.04 en détail (preuve, Gibbs, auto-évaluation), puis AC13.02 et AC13.03 plus vite.
5. **6:00 – 8:30** : code Symfony : `PortailController` → `templates` → `base.html.twig` → `app.css`.
6. **8:30 – 10:00** : modification en direct (§6) + conclusion « pourquoi m'embaucher ».

# 3. Expliquer le code (Controller → Template → Base)

![Architecture du projet](../public/images/Portfolio/architecture.png)

**Phrase clé** : « Le navigateur demande une adresse. Le **contrôleur** reconnaît l'adresse (la route) et appelle `render()` avec un **template**. Le template **hérite** de `base.html.twig`, qui contient tout ce qui est commun : head, menu, pied de page. Le CSS est dans un seul fichier. »

| Fichier | Rôle | D'où ça vient |
|---|---|---|
| `src/Controller/PortailController.php` | 1 méthode = 1 page. `#[Route('/cv', name: 'cv')]` associe l'adresse `/cv` à la méthode. `render()` choisit le template. Le tableau `['title' => 'Mon CV']` envoie une variable au template. | Notes de cours : Controller |
| `templates/base.html.twig` | Squelette HTML commun : doctype, `lang`, `charset`, `title`, viewport, liens CSS, menu, `main`, pied de page. | TP M2 + TP M3 + notes : Base Twig |
| `templates/portail/*.html.twig` | Contenu de chaque page. `{% extends %}` reprend la base ; `{% block body %}` remplace le contenu. | Notes : Template |
| `assets/styles/app.css` | Mise en forme : variables, Flexbox (menu), Grid (photos, CV), `@media` (mobile et impression). | TP M3 |
| `public/images/` | Dossier où ranger les photos. | TP M2 |
| `.env` | Variables d'environnement (dont `DEFAULT_URI`). | Symfony |

**Syntaxe Twig à connaître (seulement 4 choses)** : `{# commentaire #}`, `{% extends 'base.html.twig' %}`, `{% block nom %}…{% endblock %}`, `{{ variable }}`. Plus les fonctions `path('nom-de-route')` (adresse d'une page) et `asset('...')` (adresse d'un fichier CSS).

**Notions des TP utilisées** : TP M2 : squelette, un seul `h1`, balises sémantiques, `figure`/`figcaption`, `label for`/`id`, `required`, `type="email"`, `alt`. TP M3 : fichier CSS externe, classes, variables `:root`, Flexbox, Grid (`repeat(3, 1fr)`), `@media (max-width: 600px)`, `max-width` des images, aucun attribut `style`.

# 4. L'initiative : animation « machine à écrire »

**Ce que ça fait** : sous le nom, la phrase « Networks & cybersecurity » s'écrit lettre par lettre en 3 secondes, puis un curseur clignote. **Aucun JavaScript**, uniquement du CSS.

**Où** : `templates/portail/accueil.html.twig` (`<p class="typewriter">`) et `assets/styles/app.css` (classe `.typewriter` + 2 `@keyframes`).

```css
.typewriter {
    font-family: "Courier New", monospace;
    white-space: nowrap;
    overflow: hidden;
    width: 25ch;
    border-right: 3px solid var(--bleu);
    animation:
        ecriture 3s steps(25) 1,
        curseur 0.8s step-end infinite;
}
@keyframes ecriture { from { width: 0; } to { width: 25ch; } }
@keyframes curseur  { 50% { border-right-color: transparent; } }
```

## Explication ligne par ligne (à dire à l'oral)

- **`font-family: monospace`** : toutes les lettres ont la même largeur. L'unité `ch` = la largeur d'une lettre. `25ch` = la place de 25 lettres.
- **`white-space: nowrap`** : le texte reste sur une seule ligne.
- **`overflow: hidden`** : tout ce qui dépasse de la largeur du paragraphe est caché. C'est le secret : on ne fait pas apparaître les lettres, on **agrandit la fenêtre** qui les montre.
- **`width: 25ch`** : largeur finale (24 lettres + 1 pour le curseur).
- **`border-right`** : le trait à droite du paragraphe joue le rôle de curseur. Il suit le bord qui grandit.
- **`animation`** : lance deux animations. Format : `nom durée vitesse répétitions`.
- **`steps(25)`** : la largeur avance par 25 « marches » au lieu d'un mouvement continu, donc lettre par lettre.
- **`@keyframes ecriture`** : décrit le changement : la largeur passe de `0` (`from`) à `25ch` (`to`).
- **`@keyframes curseur`** : à 50 % de la durée, la couleur du trait devient transparente. `step-end` = bascule brutale (clignote, ne s'estompe pas). `infinite` = répété sans fin.
- **`@media (prefers-reduced-motion: reduce)`** : bonus ; si le visiteur a désactivé les animations dans son système, on les coupe. (Même notion de `@media` que le TP M3.)

## Si on vous demande de la modifier

| Demande | Quoi changer |
|---|---|
| Changer le texte | Le texte dans `accueil.html.twig`, puis compter les lettres `N` et mettre `width: (N+1)ch`, `steps(N+1)` et le `to { width: (N+1)ch }`. |
| Plus lent / plus rapide | `3s` dans `animation: ecriture 3s ...` |
| Curseur plus rapide | `0.8s` dans `curseur 0.8s ...` |
| Changer la couleur | `--bleu` dans `:root` (change aussi le reste du site) |
| Supprimer l'animation | Supprimer les lignes `animation:` (ou enlever la classe `typewriter` du `<p>`) |

**Pourquoi c'est une initiative** : le TP ne l'enseigne pas ; je l'ai cherchée, comprise et testée pour donner une identité à mon site sans alourdir le code (pas de JavaScript, pas de bibliothèque).

# 5. Ouvrir le projet à l'IUT depuis GitHub

**Première fois (sur votre PC)** :

```
cd portfolio_SAE1_04_version_commentee
git init
git add .
git commit -m "Portfolio SAE 1.04"
git branch -M main
git remote add origin https://github.com/VOTRE-COMPTE/portfolio-sae.git
git push -u origin main
```
(créer d'abord un dépôt vide sur github.com ; ne pas committer `vendor/` ni `var/` : déjà exclus par `.gitignore`.)

**À l'IUT (PC fixe)** :

```
git clone https://github.com/VOTRE-COMPTE/portfolio-sae.git
cd portfolio-sae
composer install
symfony server:start
```
Puis ouvrir `http://127.0.0.1:8000`. Sans la commande `symfony` : `php -S 127.0.0.1:8000 -t public public/index.php`.

## Erreur `Environment variable not found: "DEFAULT_URI"`

- **Cause** : `config/packages/routing.yaml` demande `%env(DEFAULT_URI)%`, mais `.env` ne la définissait pas.
- **Correction (déjà faite dans cette version)** : dans `.env`, ligne `DEFAULT_URI=http://127.0.0.1:8000`.
- **Ensuite** : `composer install` puis `php bin/console cache:clear`.

# 6. Modifications à savoir faire en direct

1. **Changer une couleur** : `assets/styles/app.css`, variable `--bleu` dans `:root`. Tout le site change.
2. **Changer un texte** : ouvrir le template de la page (ex. `cv.html.twig`), modifier le texte entre les balises.
3. **Ajouter une photo** : copier le fichier dans `public/images/`, puis dans le template remplacer `<div class="photo-empty">…</div>` par `<img src="/images/photo.jpg" alt="Description précise">`.
4. **Ajouter une page** (3 étapes) :
   - *Controller* : ajouter dans `PortailController.php`
     ```php
     #[Route('/contact', name: 'contact')]
     public function contact(): Response
     {
         return $this->render('portail/contact.html.twig');
     }
     ```
   - *Template* : créer `templates/portail/contact.html.twig` avec `{% extends 'base.html.twig' %}` et `{% block body %}…{% endblock %}`.
   - *Menu* : ajouter dans `base.html.twig` : `<li><a href="{{ path('contact') }}">Contact</a></li>`
5. **Changer l'affichage mobile** : `@media (max-width: 600px)` en bas de `app.css` (tester avec F12 → icône téléphone).
6. **Ajouter un 4e AC** : copier un bloc `<article class="ac-card">…</article>` dans `portfolio.html.twig` et changer le titre.

# 7. Portfolio : les 3 AC et comment les défendre

Le jury note l'auto-évaluation, la **preuve** et l'**analyse réflexive** (Gibbs : ① Expérience, ② Sentiments, ③ Évaluation, ④ Analyse, ⑤ Conclusion, ⑥ Plan d'action). Chaque AC doit avoir une **preuve ciblée** (capture, code, schéma), pas un compte rendu de TP entier, et une **auto-évaluation de 1 (débutant) à 4 (autonome)** justifiée.

| AC | Niveau de détail | Preuve possible | Ce qui reste à faire |
|---|---|---|---|
| **AC13.04** Connaître l'architecture et les technologies d'un site Web | Principal | Schéma `public/images/Portfolio/architecture.png` ou capture de l'arborescence du projet | Écrire ②③⑤⑥ ; choisir la note /4 ; insérer la preuve |
| **AC13.02** Lire, exécuter, corriger et modifier un programme | Court | Capture de l'erreur `DEFAULT_URI` + de la ligne ajoutée dans `.env` | Écrire ②③④⑤⑥ ; note /4 |
| **AC13.03** Traduire un algorithme dans un langage donné | Court | Un extrait de code d'un TP de programmation | Choisir le TP réel, tout écrire. Si vous n'avez pas de preuve honnête, remplacez-le par **AC13.01** (utiliser un système informatique et ses outils : Git, Composer, terminal), bien prouvé par ce projet. |

**Conseil** : n'écrivez que ce que vous pouvez expliquer. Un jury demande « pourquoi cette note ? » : appuyez-vous sur les indicateurs de l'AC.

# 8. Questions probables et réponses courtes

- **Quelle est la différence entre HTML et CSS ?** HTML dit ce que sont les choses (titre, menu) ; CSS dit à quoi elles ressemblent.
- **Pourquoi un `base.html.twig` ?** Pour écrire le head, le menu et le pied de page une seule fois ; les pages l'héritent avec `extends`.
- **Que fait le contrôleur ?** Il reçoit l'adresse (route) et choisit le template avec `render()`.
- **À quoi sert `path('cv')` ?** À générer l'adresse de la route nommée `cv` : si l'adresse change, les liens suivent.
- **Pourquoi Bootswatch ?** Exigé par le cahier des charges : thème Bootstrap prêt à l'emploi (card, boutons, container).
- **Flexbox ou Grid ?** Flexbox pour aligner sur une ligne (menu) ; Grid pour une grille de blocs (photos, CV).
- **Comment c'est responsive ?** `meta viewport` + `@media (max-width: 600px)` qui passe les colonnes en une seule.
- **Comment le visiteur imprime le CV ?** Formulaire → page CV → Ctrl+P → PDF ; `@media print` masque le menu et le pied de page.
- **Pourquoi pas de base de données ?** Le cahier des charges l'interdit pour le formulaire ; le formulaire ne stocke rien.
- **Comment protégez-vous le site des copies ?** Pied de page : copyright, nom, année, mention de reproduction interdite, crédits des images.
