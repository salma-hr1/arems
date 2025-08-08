<?php

namespace App\Repository;

use App\Entity\ParcoursTouristique;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ParcoursTouristique>
 */
class ParcoursTouristiqueRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ParcoursTouristique::class);
    }

// src/Repository/ParcoursTouristiqueRepository.php

public function findAllOrderedByName(): array
{
    return $this->createQueryBuilder('p')
        ->orderBy('p.nom', 'ASC')
        ->getQuery()
        ->getResult();
}

public function findByDifficulty(string $difficulty): array
{
    return $this->createQueryBuilder('p')
        ->where('p.difficulte = :difficulte')
        ->setParameter('difficulte', $difficulty)
        ->orderBy('p.nom', 'ASC')
        ->getQuery()
        ->getResult();
}}
