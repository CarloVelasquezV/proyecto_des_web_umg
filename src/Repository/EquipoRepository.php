<?php
// src/Repository/EquipoRepository.php
namespace App\Repository;

use App\Entity\Equipo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class EquipoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Equipo::class);
    }

    public function findAllActivos(): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.ACTIVO = :ACTIVO')
            ->setParameter('ACTIVO', true)
            ->orderBy('e.ID', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
