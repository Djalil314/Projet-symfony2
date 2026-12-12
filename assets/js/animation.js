// ============================================================
// ANIMATION JS : les blocs apparaissent en douceur quand on défile la page.
// Fichier AJOUTÉ (JavaScript : hors TP M2/M3, donc volontairement très court).
// Le mouvement lui-même est fait par le CSS (classe .reveal dans theme-sombre.css) ;
// le JavaScript sert seulement à DÉCLENCHER l'animation au bon moment.
// ============================================================

// 1) On choisit les éléments à animer avec des sélecteurs CSS (ceux d'app.css).
const blocs = document.querySelectorAll('.ac-card, .cv-entry, .photo-placeholder, .more-card');

// 2) L'observateur surveille quand un bloc entre dans l'écran visible.
const observateur = new IntersectionObserver(function (entrees) {
    entrees.forEach(function (entree) {
        if (entree.isIntersecting) {
            // Le bloc est visible : on ajoute la classe .visible (le CSS fait l'animation)...
            entree.target.classList.add('visible');
            // ...et on arrête de le surveiller : l'animation ne se joue qu'une fois.
            observateur.unobserve(entree.target);
        }
    });
});

// 3) Pour chaque bloc : on le cache avec .reveal, puis on le fait surveiller.
blocs.forEach(function (bloc) {
    bloc.classList.add('reveal');
    observateur.observe(bloc);
});
