<?php

namespace App\Controller;

use App\Entity\ParcoursTouristique;
use App\Repository\ParcoursTouristiqueRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Annotation\Route;

class ParcoursTouristiqueController extends AbstractController
{
    #[Route('/sentiers', name: 'parcours_index')]
    public function index(Request $request, ParcoursTouristiqueRepository $repo): Response
    {
        $difficulty = $request->query->get('difficulte');
        $trails = $difficulty ? $repo->findByDifficulty($difficulty) : $repo->findAllOrderedByName();
        
        return $this->render('parcours/index.html.twig', [
            'trails' => $trails,
            'current_difficulty' => $difficulty,
        ]);
    }


#[Route('/parcours/{slug}', name: 'parcours_show')]
public function show(string $slug, ParcoursTouristiqueRepository $repo): Response
{
    $parcours = $repo->findOneBy(['slug' => $slug]);

    if (!$parcours) {
        throw $this->createNotFoundException('Parcours non trouvé');
    }

    $points = $parcours->getPoints();

    return $this->render('parcours/show.html.twig', [
        'parcours' => $parcours,
        'points' => $points,
    ]);
}

    #[Route('/parcours/{id}/map', name: 'parcours_map')]
    public function map(int $id, ParcoursTouristiqueRepository $repo): Response
    {
        $parcours = $repo->find($id);

        if (!$parcours) {
            throw new NotFoundHttpException('Parcours non trouvé');
        }

        return $this->render('parcours/map.html.twig', [
            'parcours' => $parcours,
        ]);
    }
}