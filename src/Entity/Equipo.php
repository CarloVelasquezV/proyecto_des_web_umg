<?php
// src/Entity/Equipo.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: "App\Repository\EquipoRepository")]
#[ORM\Table(name: "equipo")]
class Equipo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $ID = null;

    #[ORM\Column(type: "string", length: 100)]
    private ?string $NOMBRE = null;

    #[ORM\Column(type: "boolean", options: ["default" => 1])]
    private bool $ACTIVO = true;
    
    public function getId(): ?int { return $this->ID; } 
    public function getNombre(): ?string { return $this->NOMBRE; } 
    public function setNombre(string $NOMBRE): self { $this->NOMBRE = $NOMBRE; return $this; } 
    public function isActivo(): bool { return $this->ACTIVO; }  
    public function setActivo(bool $ACTIVO): self { $this->ACTIVO = $ACTIVO; return $this; }
}
