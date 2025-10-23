<?php
// src/Repository/GolRepository.php
namespace App\Repository;

use App\Entity\Gol;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class GolRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Gol::class);
    }

    public function findAllActivosWithJoins(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT
              g.ID AS gol_id,
              g.FECHA_HORA AS fecha_hora,
              g.PARTIDO_ID AS partido_id,
              p.ID AS jugador_id,
              per.NOMBRE AS jugador_nombre,
              per.NOMBRE_COMPLEMENTO AS jugador_nombre_complemento,
              per.APELLIDO_1 AS jugador_apellido_1,
              per.APELLIDO_2 AS jugador_apellido_2,
              part.EQUIPO_ID_LOCAL AS equipo_local_id,
              el.NOMBRE AS equipo_local_nombre,
              part.EQUIPO_ID_VISITANTE AS equipo_visitante_id,
              ev.NOMBRE AS equipo_visitante_nombre,
              j.FECHA_HORA AS jornada_fecha_hora
            FROM gol g
            LEFT JOIN jugador p ON p.ID = g.JUGADOR_ID
            LEFT JOIN persona per ON per.ID = p.PERSONA_ID
            LEFT JOIN partido part ON part.ID = g.PARTIDO_ID
            LEFT JOIN equipo el ON el.ID = part.EQUIPO_ID_LOCAL
            LEFT JOIN equipo ev ON ev.ID = part.EQUIPO_ID_VISITANTE
            LEFT JOIN jornada j ON j.ID = part.JORNADA_ID
            WHERE g.ACTIVO = 1
            ORDER BY g.FECHA_HORA DESC
        ";

        $stmt = $conn->executeQuery($sql);
        $rows = $stmt->fetchAllAssociative();
        return $rows;
    }

    public function jugadorPerteneceAlPartido(int $jugadorId, int $partidoId): bool
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT 1
            FROM jugador j
            JOIN partido p ON (j.EQUIPO_ID = p.EQUIPO_ID_LOCAL OR j.EQUIPO_ID = p.EQUIPO_ID_VISITANTE)
            WHERE j.ID = :jugadorId AND p.ID = :partidoId AND j.ACTIVO = 1 AND p.ACTIVO = 1
            LIMIT 1
        ";
        $stmt = $conn->executeQuery($sql, ['jugadorId' => $jugadorId, 'partidoId' => $partidoId]);
        $row = $stmt->fetchAssociative();
        return (bool)$row;
    }
}
