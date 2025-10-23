<?php
// src/Repository/ArbitroRepository.php
namespace App\Repository;

use App\Entity\Arbitro;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ArbitroRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Arbitro::class);
    }

    public function findAllActivos(): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.ACTIVO = :activo')
            ->setParameter('activo', true)
            ->orderBy('a.ID', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByPersonaId(int $personaId): ?Arbitro
    {
        return $this->findOneBy(['PERSONA_ID' => $personaId, 'ACTIVO' => true]);
    }

    public function findAllActivosWithPersona(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        
        $sql = "
            SELECT a.ID as arbitro_id, a.PERSONA_ID, p.NOMBRE, p.NOMBRE_COMPLEMENTO, p.APELLIDO_1, p.APELLIDO_2, p.FOTOGRAFIA, p.FECHA_NACIMIENTO
            FROM arbitro a
            LEFT JOIN persona p ON p.ID = a.PERSONA_ID
            WHERE a.ACTIVO = 1
            ORDER BY a.ID ASC
        ";

        $stmt = $conn->executeQuery($sql);
        $rows = $stmt->fetchAllAssociative();

        return $rows;
    }
}
