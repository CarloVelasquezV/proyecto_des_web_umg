<?php
// src/Repository/PartidoRepository.php
namespace App\Repository;

use App\Entity\Partido;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class PartidoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Partido::class);
    }

    public function findAllActivos(): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.ACTIVO = :ACTIVO')
            ->setParameter('ACTIVO', true)
            ->orderBy('p.ID', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findAllActivosWithJoins(): array
    {
        $conn = $this->getEntityManager()->getConnection();

        $sql = "
            SELECT
              p.ID AS partido_id,
              p.EQUIPO_ID_LOCAL AS equipo_local_id,
              el.NOMBRE AS equipo_local_nombre,
              p.EQUIPO_ID_VISITANTE AS equipo_visitante_id,
              ev.NOMBRE AS equipo_visitante_nombre,
              p.ARBITRO_ID AS arbitro_id,
              a.PERSONA_ID AS arbitro_persona_id,
              per.NOMBRE AS arbitro_nombre,
              per.NOMBRE_COMPLEMENTO AS arbitro_nombre_complemento,
              per.APELLIDO_1 AS arbitro_apellido_1,
              per.APELLIDO_2 AS arbitro_apellido_2,
              p.JORNADA_ID AS jornada_id,
              j.FECHA_HORA AS jornada_fecha_hora
            FROM partido p
            LEFT JOIN equipo el ON el.ID = p.EQUIPO_ID_LOCAL
            LEFT JOIN equipo ev ON ev.ID = p.EQUIPO_ID_VISITANTE
            LEFT JOIN arbitro a ON a.ID = p.ARBITRO_ID
            LEFT JOIN persona per ON per.ID = a.PERSONA_ID
            LEFT JOIN jornada j ON j.ID = p.JORNADA_ID
            WHERE p.ACTIVO = 1
            ORDER BY j.FECHA_HORA ASC, p.ID ASC
        ";

        $stmt = $conn->executeQuery($sql);
        $rows = $stmt->fetchAllAssociative();

        return $rows;
    }

    public function existsByJornada(int $jornadaId): bool
    {
        $cnt = (int) $this->createQueryBuilder('p')
            ->select('COUNT(p.ID)')
            ->andWhere('p.JORNADA_ID = :j')
            ->andWhere('p.ACTIVO = :ACTIVO')
            ->setParameter('j', $jornadaId)
            ->setParameter('ACTIVO', true)
            ->getQuery()
            ->getSingleScalarResult();
        return $cnt > 0;
    }

    public function arbitroAsignadoEnJornada(int $arbitroId, int $jornadaId): bool
    {
        $cnt = (int) $this->createQueryBuilder('p')
            ->select('COUNT(p.ID)')
            ->andWhere('p.ARBITRO_ID = :a')
            ->andWhere('p.JORNADA_ID = :j')
            ->andWhere('p.ACTIVO = :ACTIVO')
            ->setParameter('a', $arbitroId)
            ->setParameter('j', $jornadaId)
            ->setParameter('ACTIVO', true)
            ->getQuery()
            ->getSingleScalarResult();
        return $cnt > 0;
    }

    public function equipoAsignadoEnJornada(int $equipoId, int $jornadaId): bool
    {
        $cnt = (int) $this->createQueryBuilder('p')
            ->select('COUNT(p.ID)')
            ->andWhere('p.JORNADA_ID = :j')
            ->andWhere('p.ACTIVO = :ACTIVO')
            ->andWhere('(p.EQUIPO_ID_LOCAL = :e OR p.EQUIPO_ID_VISITANTE = :e)')
            ->setParameter('j', $jornadaId)
            ->setParameter('e', $equipoId)
            ->setParameter('ACTIVO', true)
            ->getQuery()
            ->getSingleScalarResult();
        return $cnt > 0;
    }
}
