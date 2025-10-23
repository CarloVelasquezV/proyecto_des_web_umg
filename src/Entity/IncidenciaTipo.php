<?php
// src/Entity/IncidenciaTipo.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: "App\Repository\IncidenciaTipoRepository")]
#[ORM\Table(name: "incidencia_tipo")]
class IncidenciaTipo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $ID = null;

    #[ORM\Column(type: "string", length: 50)]
    private ?string $TIPO = null;

    #[ORM\Column(type: "boolean", options: ["default" => 1])]
    private bool $ACTIVO = true;

    public function getId(): ?int { return $this->ID; }
    public function getTipo(): ?string { return $this->TIPO; }
    public function setTipo(string $TIPO): self { $this->TIPO = $TIPO; return $this; }
    public function isActivo(): bool { return $this->ACTIVO; }
    public function setActivo(bool $ACTIVO): self { $this->ACTIVO = $ACTIVO; return $this; }
}
