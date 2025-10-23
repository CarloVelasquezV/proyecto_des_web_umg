<?php
// src/Repository/JugadorRepository.php
namespace App\Repository;

use App\Entity\Jugador;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class JugadorRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Jugador::class);
    }

    public function findAllActivos(): array
    {
        return $this->createQueryBuilder('j')
            ->andWhere('j.ACTIVO = :ACTIVO')
            ->setParameter('ACTIVO', true)
            ->orderBy('j.ID', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByPersonaId(int $personaId): ?Jugador
    {
        return $this->findOneBy(['PERSONA_ID' => $personaId, 'ACTIVO' => true]);
    }

    public function findAllActivosWithPersonaEquipo(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT j.ID as jugador_id, j.PERSONA_ID, j.EQUIPO_ID, p.NOMBRE, p.NOMBRE_COMPLEMENTO, p.APELLIDO_1, p.APELLIDO_2, p.FOTOGRAFIA, p.FECHA_NACIMIENTO, e.NOMBRE AS EQUIPO_NOMBRE
            FROM jugador j
            LEFT JOIN persona p ON p.ID = j.PERSONA_ID
            LEFT JOIN equipo e ON e.ID = j.EQUIPO_ID
            WHERE j.ACTIVO = 1
            ORDER BY j.ID ASC
        ";

        $stmt = $conn->executeQuery($sql);
        $rows = $stmt->fetchAllAssociative();

        return $rows;
    }
}
