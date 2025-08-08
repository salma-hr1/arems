<?php

namespace App\Controller;

use App\Entity\CategorieEspece;
use App\Entity\Espece;
use App\Repository\CategorieEspeceRepository;
use App\Repository\EspeceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CategorieEspeceController extends AbstractController
{
    #[Route('/categorie/{slug}', name: 'categorie_detail')]
    public function show(
        CategorieEspeceRepository $categorieRepo,
        EspeceRepository $especeRepo,
        EntityManagerInterface $entityManager,
        string $slug
    ): Response {
        $categorie = $categorieRepo->findOneBy(['slug' => $slug]);

        if (!$categorie) {
            throw $this->createNotFoundException('Catégorie non trouvée.');
        }

        // 🔎 OPTION 1 : via relation Doctrine (si bien mappée)
        // $especes = $categorie->getEspeces();

        // 🔎 OPTION 2 : requête directe (plus fiable si relation bug)
        $especes = $especeRepo->findBy(['categorie' => $categorie]);

        return $this->render('categorie/show.html.twig', [
            'categorie' => $categorie,
            'especes' => $especes,
        ]);
    }
}
