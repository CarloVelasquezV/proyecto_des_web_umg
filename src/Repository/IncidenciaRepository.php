<?php
// src/Repository/IncidenciaRepository.php
namespace App\Repository;

use App\Entity\Incidencia;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class IncidenciaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Incidencia::class);
    }

    public function findAllActivosWithJoins(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = "
            SELECT
              i.ID AS incidencia_id,
              i.FECHA_HORA AS fecha_hora,
              i.FECHA_HORA_SUSPENCION AS fecha_hora_suspencion,
              i.DETALLE AS detalle,
              i.TIPO_ID AS tipo_id,
              t.TIPO AS tipo_nombre,
              i.JUGADOR_ID AS jugador_id,
              per.NOMBRE AS jugador_nombre,
              per.NOMBRE_COMPLEMENTO AS jugador_nombre_complemento,
              per.APELLIDO_1 AS jugador_apellido_1,
              per.APELLIDO_2 AS jugador_apellido_2,
              i.PARTIDO_ID AS partido_id,
              part.EQUIPO_ID_LOCAL AS equipo_local_id,
              el.NOMBRE AS equipo_local_nombre,
              part.EQUIPO_ID_VISITANTE AS equipo_visitante_id,
              ev.NOMBRE AS equipo_visitante_nombre,
              j.FECHA_HORA AS jornada_fecha_hora
            FROM incidencia i
            LEFT JOIN incidencia_tipo t ON t.ID = i.TIPO_ID
            LEFT JOIN jugador ju ON ju.ID = i.JUGADOR_ID
            LEFT JOIN persona per ON per.ID = ju.PERSONA_ID
            LEFT JOIN partido part ON part.ID = i.PARTIDO_ID
            LEFT JOIN equipo el ON el.ID = part.EQUIPO_ID_LOCAL
            LEFT JOIN equipo ev ON ev.ID = part.EQUIPO_ID_VISITANTE
            LEFT JOIN jornada j ON j.ID = part.JORNADA_ID
            WHERE i.ACTIVO = 1
            ORDER BY i.FECHA_HORA DESC
        ";
        $stmt = $conn->executeQuery($sql);
        return $stmt->fetchAllAssociative();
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
    
    public function jugadorPerteneceAlEquipo(int $jugadorId, int $equipoId): bool
    {
        $qb = $this->createQueryBuilder('i')
            ->select('COUNT(ju.ID)')
            ->from('jugador', 'ju')
            ;
        $conn = $this->getEntityManager()->getConnection();
        $sql = "SELECT 1 FROM jugador WHERE ID = :jugadorId AND EQUIPO_ID = :equipoId AND ACTIVO = 1 LIMIT 1";
        $stmt = $conn->executeQuery($sql, ['jugadorId' => $jugadorId, 'equipoId' => $equipoId]);
        $row = $stmt->fetchAssociative();
        return (bool)$row;
    }
}
