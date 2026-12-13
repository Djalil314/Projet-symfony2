// Anime les éléments lorsqu'ils entrent dans la zone visible.
const blocs = document.querySelectorAll('.ac-card, .cv-entry, .photo-placeholder, .more-card');

const observateur = new IntersectionObserver(function (entrees) {
    entrees.forEach(function (entree) {
        if (entree.isIntersecting) {
            entree.target.classList.add('visible');
            observateur.unobserve(entree.target);
        }
    });
});

blocs.forEach(function (bloc) {
    bloc.classList.add('reveal');
    observateur.observe(bloc);
});
