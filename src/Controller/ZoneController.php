<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ZoneController extends AbstractController
{
    #[Route('/zones', name: 'app_zones')]
    public function index(ZoneRepository $zoneRepo): Response
    {
        $zones = $zoneRepo->findAll();
        return $this->render('zone/index.html.twig', [
            'zones' => $zones,
        ]);
    }

}
