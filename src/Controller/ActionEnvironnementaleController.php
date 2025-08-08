<?php
namespace App\Controller;

use App\Repository\ActionEnvironnementaleRepository;
use App\Repository\DetailsActionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ActionEnvironnementaleController extends AbstractController
{
    #[Route('/action/{slug}', name: 'action_detail')]
    public function detail(
        string $slug,
        ActionEnvironnementaleRepository $actionRepository,
        DetailsActionRepository $detailsActionRepository
    ): Response {
        $action = $actionRepository->findOneBy(['slug' => $slug]);

        if (!$action) {
            throw $this->createNotFoundException('Action non trouvée.');
        }

        $details = $detailsActionRepository->findBy(['action' => $action]);

        return $this->render('action/detail.html.twig', [
            'action' => $action,
            'details' => $details,
        ]);
    }
}
