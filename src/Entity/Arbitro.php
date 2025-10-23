<?php
// src/Entity/Arbitro.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: "App\Repository\ArbitroRepository")]
#[ORM\Table(name: "arbitro")]
class Arbitro
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: "ID", type: "integer")]
    public ?int $ID = null;

    #[ORM\Column(name: "PERSONA_ID", type: "integer")]
    public int $PERSONA_ID;

    #[ORM\Column(name: "ACTIVO", type: "boolean", options: ["default" => 1])]
    public bool $ACTIVO = true;

    public function getId(): ?int { return $this->ID; }
    public function getPersonaId(): int { return $this->PERSONA_ID; }
    public function setPersonaId(int $PERSONA_ID): self { $this->PERSONA_ID = $PERSONA_ID; return $this; }
    public function isActivo(): bool { return $this->ACTIVO; }
    public function setActivo(bool $ACTIVO): self { $this->ACTIVO = $ACTIVO; return $this; }
}
