<?php
// src/Repository/IncidenciaTipoRepository.php
namespace App\Repository;

use App\Entity\IncidenciaTipo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class IncidenciaTipoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, IncidenciaTipo::class);
    }

    public function findAllActivos(): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.ACTIVO = :ACTIVO')
            ->setParameter('ACTIVO', true)
            ->orderBy('t.ID', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
