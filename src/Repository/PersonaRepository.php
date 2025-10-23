<?php
// src/Repository/PersonaRepository.php
namespace App\Repository;

use App\Entity\Persona;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class PersonaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Persona::class);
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

    public function findAllActivosBySearch(string $q): array
    {
        $qb = $this->createQueryBuilder('p')
            ->andWhere('p.ACTIVO = :ACTIVO')
            ->setParameter('ACTIVO', true)
            ->orderBy('p.NOMBRE', 'ASC')
            ->addOrderBy('p.APELLIDO_1', 'ASC');

        if ($q !== null && trim($q) !== '') {
            $term = '%' . mb_strtolower(trim($q)) . '%';
            $qb->andWhere(
                $qb->expr()->orX(
                    $qb->expr()->like('LOWER(p.NOMBRE)', ':t'),
                    $qb->expr()->like('LOWER(p.NOMBRE_COMPLEMENTO)', ':t'),
                    $qb->expr()->like('LOWER(p.APELLIDO_1)', ':t'),
                    $qb->expr()->like('LOWER(p.APELLIDO_2)', ':t')
                )
            )->setParameter('t', $term);
        }

        return $qb->getQuery()->getResult();
    }

    public function findEligibleForPlayer(bool $mustBeMinor = true): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $now = (new \DateTime())->format('Y-m-d H:i:s');
        $cmp = $mustBeMinor ? '< 18' : '>= 18';

        $sql = "
        SELECT p.*
        FROM persona p
        WHERE p.ACTIVO = 1
          AND (TIMESTAMPDIFF(YEAR, p.FECHA_NACIMIENTO, NOW()) {$cmp})
          AND NOT EXISTS (SELECT 1 FROM jugador j WHERE j.PERSONA_ID = p.ID AND j.ACTIVO = 1)
          AND NOT EXISTS (SELECT 1 FROM arbitro a WHERE a.PERSONA_ID = p.ID AND a.ACTIVO = 1)
        ORDER BY p.NOMBRE ASC, p.APELLIDO_1 ASC
        ";

        $stmt = $conn->executeQuery($sql);
        $rows = $stmt->fetchAllAssociative();

        $entities = [];
        foreach ($rows as $row) {
            $entities[] = $this->_hydratePersona($row);
        }
        return $entities;
    }

    private function _hydratePersona(array $row): Persona
    {
        $p = new Persona();
        $p->setId((int)$row['ID']);
        $p->setNombre($row['NOMBRE']);
        $p->setNombreComplemento($row['NOMBRE_COMPLEMENTO'] ?? null);
        $p->setApellido_1($row['APELLIDO_1'] ?? null);
        $p->setApellido_2($row['APELLIDO_2'] ?? null);
        $p->setActivo((bool)$row['ACTIVO']);
        $p->setFotografia($row['FOTOGRAFIA'] ?? null);
        $p->setFechaNacimiento($row['FECHA_NACIMIENTO'] ? new \DateTime($row['FECHA_NACIMIENTO']) : null);
        return $p;
    }
}
