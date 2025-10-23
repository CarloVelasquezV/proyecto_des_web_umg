<?php
// src/Entity/Partido.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: "App\Repository\PartidoRepository")]
#[ORM\Table(name: "partido")]
class Partido
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: "ID", type: "integer")]
    private ?int $ID = null;

    #[ORM\Column(type: "integer")]
    private int $EQUIPO_ID_LOCAL;

    #[ORM\Column(type: "integer")]
    private int $EQUIPO_ID_VISITANTE;

    #[ORM\Column(type: "integer")]
    private int $ARBITRO_ID;

    #[ORM\Column(type: "integer")]
    private int $JORNADA_ID;

    #[ORM\Column(type: "boolean", options: ["default" => 1])]
    private bool $ACTIVO = true;

    public function getId(): ?int { return $this->ID; }
    public function getEquipoIdLocal(): int { return $this->EQUIPO_ID_LOCAL; }
    public function setEquipoIdLocal(int $EQUIPO_ID_LOCAL): self { $this->EQUIPO_ID_LOCAL = $EQUIPO_ID_LOCAL; return $this; }
    public function getEquipoIdVisitante(): int { return $this->EQUIPO_ID_VISITANTE; }
    public function setEquipoIdVisitante(int $EQUIPO_ID_VISITANTE): self { $this->EQUIPO_ID_VISITANTE = $EQUIPO_ID_VISITANTE; return $this; }
    public function getArbitroId(): int { return $this->ARBITRO_ID; }
    public function setArbitroId(int $ARBITRO_ID): self { $this->ARBITRO_ID = $ARBITRO_ID; return $this; }
    public function getJornadaId(): int { return $this->JORNADA_ID; }
    public function setJornadaId(int $JORNADA_ID): self { $this->JORNADA_ID = $JORNADA_ID; return $this; }
    public function isActivo(): bool { return $this->ACTIVO; }
    public function setActivo(bool $ACTIVO): self { $this->ACTIVO = $ACTIVO; return $this; }
}
