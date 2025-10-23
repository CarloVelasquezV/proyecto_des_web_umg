<?php
// src/Entity/Jugador.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: "App\Repository\JugadorRepository")]
#[ORM\Table(name: "jugador")]
class Jugador
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: "ID", type: "integer")]
    private ?int $ID = null;

    #[ORM\Column(name: "PERSONA_ID", type: "integer")]
    private int $PERSONA_ID;

    #[ORM\Column(name: "EQUIPO_ID", type: "integer")]
    private int $EQUIPO_ID;

    #[ORM\Column(name: "ACTIVO", type: "boolean", options: ["default" => 1])]
    private bool $ACTIVO = true;

    public function getId(): ?int { return $this->ID; }
    public function getPersonaId(): int { return $this->PERSONA_ID; }
    public function setPersonaId(int $PERSONA_ID): self { $this->PERSONA_ID = $PERSONA_ID; return $this; }
    public function getEquipoId(): int { return $this->EQUIPO_ID; }
    public function setEquipoId(int $EQUIPO_ID): self { $this->EQUIPO_ID = $EQUIPO_ID; return $this; }
    public function isActivo(): bool { return $this->ACTIVO; }
    public function setActivo(bool $ACTIVO): self { $this->ACTIVO = $ACTIVO; return $this; }
}
