<?php
// src/Repository/JornadaRepository.php
namespace App\Repository;

use App\Entity\Jornada;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class JornadaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Jornada::class);
    }

    public function findAllActivos(): array
    {
        return $this->createQueryBuilder('j')
            ->andWhere('j.ACTIVO = :ACTIVO')
            ->setParameter('ACTIVO', true)
            ->orderBy('j.FECHA_HORA', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function existsInRange(\DateTimeInterface $fecha, int $hours = 2): bool
    {
        $immutable = ($fecha instanceof \DateTimeImmutable)
            ? $fecha
            : \DateTimeImmutable::createFromMutable(\DateTime::createFromFormat('Y-m-d H:i:s', $fecha->format('Y-m-d H:i:s')) ?? new \DateTime());

        $from = $immutable->modify("-{$hours} hours");
        $to   = $immutable->modify("+{$hours} hours");

        $qb = $this->createQueryBuilder('j')
            ->select('COUNT(j.ID)')
            ->andWhere('j.ACTIVO = :ACTIVO')
            ->andWhere('j.FECHA_HORA BETWEEN :from AND :to')
            ->setParameter('ACTIVO', true)
            ->setParameter('from', $from)
            ->setParameter('to', $to);

        $result = $qb->getQuery()->getSingleScalarResult();
        return ((int)$result) > 0;
    }
}
