<?php
// src/Repository/PanelReportesRepository.php
namespace App\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class PanelReportesRepository extends ServiceEntityRepository
{
  public function __construct(ManagerRegistry $registry)
  {
    parent::__construct($registry, \App\Entity\Partido::class);
  }

  public function getPlayersForArbitroAllJornadas(int $arbitroId): array
  {
    $conn = $this->getEntityManager()->getConnection();

    $sql = "
            SELECT
              jug.ID AS jugador_id,
              per.NOMBRE AS nombre,
              per.NOMBRE_COMPLEMENTO AS nombre_complemento,
              per.APELLIDO_1 AS apellido_1,
              per.APELLIDO_2 AS apellido_2,
              per.FOTOGRAFIA AS fotografia,
              e.ID AS equipo_id,
              e.NOMBRE AS equipo_nombre,
              j.ID AS jornada_id,
              j.FECHA_HORA AS jornada_fecha_hora,
              -- obtener la fecha de suspensión aplicable (si existe)
              (
                SELECT ii.FECHA_HORA_SUSPENCION
                FROM incidencia ii
                WHERE ii.ACTIVO = 1
                  AND ii.JUGADOR_ID = jug.ID
                  AND ii.FECHA_HORA <= j.FECHA_HORA
                  AND ii.FECHA_HORA_SUSPENCION IS NOT NULL
                  AND ii.FECHA_HORA_SUSPENCION >= j.FECHA_HORA
                ORDER BY ii.FECHA_HORA_SUSPENCION DESC
                LIMIT 1
              ) AS fecha_suspension
            FROM partido p
            JOIN jornada j ON j.ID = p.JORNADA_ID
            JOIN equipo e ON (e.ID = p.EQUIPO_ID_LOCAL OR e.ID = p.EQUIPO_ID_VISITANTE) AND e.ACTIVO = 1
            JOIN jugador jug ON jug.EQUIPO_ID = e.ID AND jug.ACTIVO = 1
            LEFT JOIN persona per ON per.ID = jug.PERSONA_ID
            WHERE p.ARBITRO_ID = :arbitroId
              AND p.ACTIVO = 1
              AND j.ACTIVO = 1
            ORDER BY j.FECHA_HORA ASC, e.NOMBRE ASC, per.APELLIDO_1 ASC, per.NOMBRE ASC
        ";

    $stmt = $conn->executeQuery($sql, ['arbitroId' => $arbitroId]);
    return $stmt->fetchAllAssociative();
  }

  public function getIncidenciasPorEquipoJugador(int $equipoId, ?int $jugadorId): array
  {
    $conn = $this->getEntityManager()->getConnection();

    $sql = "
    SELECT
      CONCAT(
          IFNULL(PERSONA_JUGADOR.NOMBRE, ''), ' ',
          IFNULL(PERSONA_JUGADOR.NOMBRE_COMPLEMENTO, ''), ' ',
          IFNULL(PERSONA_JUGADOR.APELLIDO_1, ''), ' ',
          IFNULL(PERSONA_JUGADOR.APELLIDO_2, '')) AS NOMBRE_COMPLETO_JUGADOR,
        CONCAT(
          IFNULL(PERSONA_ARBITRO.NOMBRE, ''), ' ',
          IFNULL(PERSONA_ARBITRO.NOMBRE_COMPLEMENTO, ''), ' ',
          IFNULL(PERSONA_ARBITRO.APELLIDO_1, ''), ' ',
          IFNULL(PERSONA_ARBITRO.APELLIDO_2, '')) AS NOMBRE_COMPLETO_ARBITRO,
      incidencia_tipo.TIPO,
      incidencia.DETALLE,
      incidencia.FECHA_HORA,
      incidencia.FECHA_HORA_SUSPENCION,
      jornada.FECHA_HORA AS FECHA_HORA_JORNADA
      FROM
      incidencia
      INNER JOIN incidencia_tipo ON incidencia.TIPO_ID = incidencia_tipo.ID
      INNER JOIN partido ON incidencia.PARTIDO_ID = partido.ID
      INNER JOIN arbitro ON partido.ARBITRO_ID = arbitro.ID
      INNER JOIN jornada ON partido.JORNADA_ID = jornada.ID
      INNER JOIN jugador ON incidencia.JUGADOR_ID = jugador.ID
      INNER JOIN persona PERSONA_JUGADOR ON jugador.PERSONA_ID = PERSONA_JUGADOR.ID
      INNER JOIN persona PERSONA_ARBITRO ON arbitro.PERSONA_ID = PERSONA_ARBITRO.ID
      WHERE :EQUIPO IN (partido.EQUIPO_ID_LOCAL,partido.EQUIPO_ID_VISITANTE)
      AND jugador.ID = :JUGADOR OR :JUGADOR LIKE '%%'
    ";

    $stmt = $conn->executeQuery($sql, ['EQUIPO' => $equipoId, 'JUGADOR' => $jugadorId]);
    return $stmt->fetchAllAssociative();
  }

  public function getGoleadores(): array
  {
    $conn = $this->getEntityManager()->getConnection();

    $sql = "
    SELECT
      CONCAT(
          IFNULL(PERSONA_JUGADOR.NOMBRE, ''), ' ',
          IFNULL(PERSONA_JUGADOR.NOMBRE_COMPLEMENTO, ''), ' ',
          IFNULL(PERSONA_JUGADOR.APELLIDO_1, ''), ' ',
          IFNULL(PERSONA_JUGADOR.APELLIDO_2, '')) AS NOMBRE_COMPLETO_JUGADOR,
      COUNT(*) AS GOLES
      FROM gol
      INNER JOIN jugador ON gol.JUGADOR_ID = jugador.ID
      INNER JOIN persona PERSONA_JUGADOR ON jugador.PERSONA_ID = PERSONA_JUGADOR.ID
      WHERE gol.ACTIVO = 1
      GROUP BY PERSONA_JUGADOR.NOMBRE,PERSONA_JUGADOR.NOMBRE_COMPLEMENTO,PERSONA_JUGADOR.APELLIDO_1,PERSONA_JUGADOR.APELLIDO_2
      ORDER BY GOLES DESC
    ";

    $stmt = $conn->executeQuery($sql);
    return $stmt->fetchAllAssociative();
  }

  public function getReporteJugador(int $jugadorId): array
  {
    $conn = $this->getEntityManager()->getConnection();

    $sql = "


      SELECT
        j.ID AS JUGADOR_ID,
        CONCAT(
          IFNULL(p.NOMBRE, ''), ' ',
          IFNULL(p.NOMBRE_COMPLEMENTO, ''), ' ',
          IFNULL(p.APELLIDO_1, ''), ' ',
          IFNULL(p.APELLIDO_2, '')) AS NOMBRE_COMPLETO_JUGADOR,
        p.FECHA_NACIMIENTO AS FECHA_NACIMIENTO,
        TIMESTAMPDIFF(YEAR, p.FECHA_NACIMIENTO, CURDATE()) AS EDAD,
        p.FOTOGRAFIA AS FOTOGRAFIA,
        e.NOMBRE AS EQUIPO,

        (SELECT COUNT(*) FROM gol g WHERE g.JUGADOR_ID = j.ID AND g.ACTIVO = 1) AS GOLES_TOTALES,

        (SELECT COUNT(*) FROM incidencia i WHERE i.JUGADOR_ID = j.ID AND i.ACTIVO = 1) AS INCIDENCIAS_TOTALES,

        (SELECT COUNT(*) FROM incidencia i WHERE i.JUGADOR_ID = j.ID AND i.FECHA_HORA_SUSPENCION IS NOT NULL AND i.ACTIVO = 1) AS SUSPENCIONES_TOTALES,

        (
          SELECT COUNT(DISTINCT partido_id)
          FROM (
            SELECT PARTIDO_ID FROM gol WHERE JUGADOR_ID = :JUGADOR AND ACTIVO = 1
            UNION
            SELECT PARTIDO_ID FROM incidencia WHERE JUGADOR_ID = :JUGADOR AND ACTIVO = 1
          ) AS participaciones
        ) AS PARTIDOS_TOTALES

      FROM jugador j
      JOIN persona p ON j.PERSONA_ID = p.ID
      JOIN equipo e ON j.EQUIPO_ID = e.ID
      WHERE j.ID = :JUGADOR AND j.ACTIVO = 1;

    ";

    $stmt = $conn->executeQuery($sql, ['JUGADOR' => $jugadorId]);
    return $stmt->fetchAllAssociative();
  }
}
