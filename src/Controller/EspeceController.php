<?php

namespace App\Controller;

use App\Repository\EspeceRepository;    // <-- Ajouté ici
use App\Entity\Espece;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class EspeceController extends AbstractController
{
    #[Route('/espece/{slug}', name: 'espece_detail')]
    public function detail(string $slug, EspeceRepository $repo): Response
    {
        $espece = $repo->findOneBy(['slug' => $slug]);

        if (!$espece) {
            throw $this->createNotFoundException('Espèce non trouvée');
        }

        return $this->render('espece/detail.html.twig', [
            'espece' => $espece,
        ]);
    }
}
