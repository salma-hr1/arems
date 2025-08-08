<?php
namespace App\Controller;

use App\Repository\ActionEnvironnementaleRepository;
use App\Repository\ParcoursTouristiqueRepository;
use App\Repository\PartenaireRepository;
use App\Repository\CategorieEspeceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(
        ActionEnvironnementaleRepository $actionRepo,
        ParcoursTouristiqueRepository $parcoursRepo,
        PartenaireRepository $partenaireRepo,
        CategorieEspeceRepository $categorieRepo
    ): Response {
        return $this->render('home/index.html.twig', [
            'actions' => $actionRepo->findAll(),
            'trails' => $parcoursRepo->findAll(),
            'partenaires' => $partenaireRepo->findAll(),
            'categories' => $categorieRepo->findAll(),
        ]);
    }
}

