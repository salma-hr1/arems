<?php

namespace App\Controller;

use App\Entity\PointInteret;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PointInteretController extends AbstractController
{
    #[Route('/point-interet/{id}', name: 'point_interet_show')]
    public function showPoint(PointInteret $point): Response
    {
        return $this->render('point_interet/show.html.twig', [
            'point' => $point,
            'parcours' => $point->getParcours(), // Pour garder le contexte du parcours
        ]);
    }
}
