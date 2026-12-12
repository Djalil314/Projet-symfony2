<?php
// ============================================================
// CONTROLLER (notes de cours : « Controller »)
// Rôle : recevoir l'adresse demandée par le navigateur (la « route »),
// puis choisir le template Twig à afficher. Il ne contient aucun HTML.
// ============================================================

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

// Un seul contrôleur pour tout le site : une méthode = une page.
// AbstractController fournit la méthode render().
final class PortailController extends AbstractController
{
    // #[Route(adresse, name)] : l'adresse « / » appelle cette méthode.
    // Le name sert dans les templates : path('accueil').
    #[Route('/', name: 'accueil')]
    public function accueil(): Response
    {
        // render() cherche le fichier dans le dossier templates/.
        return $this->render('portail/accueil.html.twig');
    }

    // Page « Pour en savoir plus » (photos, loisirs, passions).
    #[Route('/apropos', name: 'apropos')]
    public function apropos(): Response
    {
        return $this->render('portail/apropos.html.twig');
    }

    // Page CV. Le 2e paramètre de render() est un tableau de variables
    // envoyées au template : ici 'title' devient {{ title }} dans cv.html.twig.
    #[Route('/cv', name: 'cv')]
    public function cv(): Response
    {
        return $this->render('portail/cv.html.twig', [
            'title' => 'Mon CV',
        ]);
    }

    // Page E-portfolio : les 3 apprentissages critiques (AC) choisis.
    #[Route('/portfolio', name: 'portfolio')]
    public function portfolio(): Response
    {
        return $this->render('portail/portfolio.html.twig');
    }

    // Formulaire HTML : il envoie vers la page CV (aucune base de données).
    #[Route('/inscription', name: 'inscription')]
    public function inscription(): Response
    {
        return $this->render('portail/inscription.html.twig');
    }
}
