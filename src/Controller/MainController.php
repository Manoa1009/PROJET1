<?php

namespace App\Controller;

use App\Repository\FormationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class MainController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(FormationRepository $formationRepository): Response
    {
        // On récupère toutes les formations pour la section catalogue de l'index
        $formations = $formationRepository->findAll();

        return $this->render('home/index.html.twig', [
            'formations' => $formations,
        ]);
    }

    #[Route('/catalogue', name: 'app_catalogue')]
    public function catalogue(): Response
    {
        // Au lieu de rendre un template inexistant, on redirige vers l'index 
        // à l'endroit exact de la section catalogue
        return $this->redirect($this->generateUrl('app_home') . '#catalogue');
    }

    #[Route('/expertise/{slug}', name: 'app_expertise')]
    public function expertise(string $slug): Response
    {
        $template = match ($slug) {
            'intra-entreprise' => 'expertise/intra.html.twig',
            'inter-entreprise' => 'expertise/inter.html.twig',
            'suivi-solide' => 'expertise/suivi.html.twig',
            default => throw $this->createNotFoundException('Page non trouvée'),
        };

        return $this->render($template);
    }
}