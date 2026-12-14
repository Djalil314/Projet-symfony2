<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

// Routes des pages du portfolio.
final class PortailController extends AbstractController
{
    #[Route('/', name: 'accueil')]
    public function accueil(): Response
    {
        return $this->render('portail/accueil.html.twig');
    }

    #[Route('/apropos', name: 'apropos')]
    public function apropos(): Response
    {
        return $this->render('portail/apropos.html.twig');
    }

    #[Route('/cv', name: 'cv')]
    public function cv(Request $request): Response
    {
        if (!$request->getSession()->get('cv_access_granted', false)) {
            return $this->redirectToRoute('inscription');
        }

        return $this->render('portail/cv.html.twig', [
            'title' => 'Mon CV',
        ]);
    }

    #[Route('/portfolio', name: 'portfolio')]
    public function portfolio(): Response
    {
        return $this->render('portail/portfolio.html.twig');
    }

    #[Route('/inscription', name: 'inscription', methods: ['GET', 'POST'])]
    public function inscription(Request $request): Response
    {
        $formValues = ['nom' => '', 'mail' => '', 'objet' => ''];
        $formError = null;

        if ($request->isMethod('POST')) {
            $submittedValues = $request->request->all();
            foreach ($formValues as $field => $value) {
                $submittedValue = $submittedValues[$field] ?? '';
                $formValues[$field] = is_string($submittedValue) ? trim($submittedValue) : '';
            }

            $csrfToken = $submittedValues['_token'] ?? '';
            if (!is_string($csrfToken) || !$this->isCsrfTokenValid('cv_access', $csrfToken)) {
                $formError = 'Le formulaire a expiré. Veuillez le remplir à nouveau.';
            } elseif (
                $formValues['nom'] === ''
                || $formValues['mail'] === ''
                || $formValues['objet'] === ''
                || filter_var($formValues['mail'], FILTER_VALIDATE_EMAIL) === false
            ) {
                $formError = 'Veuillez renseigner tous les champs et saisir une adresse e-mail valide.';
            } else {
                $request->getSession()->set('cv_access_granted', true);

                return $this->redirectToRoute('cv');
            }
        }

        $response = $formError === null ? null : new Response('', Response::HTTP_UNPROCESSABLE_ENTITY);

        return $this->render('portail/inscription.html.twig', [
            'formError' => $formError,
            'formValues' => $formValues,
        ], $response);
    }
}
