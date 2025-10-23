<?php
// src/Entity/Persona.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: "App\Repository\PersonaRepository")]
#[ORM\Table(name: "persona")]
class Persona
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $ID = null;

    #[ORM\Column(type: "string", length: 50)]
    private ?string $NOMBRE = null;

    #[ORM\Column(type: "string", length: 100, nullable: true)]
    private ?string $NOMBRE_COMPLEMENTO = null;

    #[ORM\Column(type: "string", length: 50, nullable: true)]
    private ?string $APELLIDO_1 = null;

    #[ORM\Column(type: "string", length: 50, nullable: true)]
    private ?string $APELLIDO_2 = null;

    #[ORM\Column(type: "boolean", options: ["default" => 1])]
    private bool $ACTIVO = true;

    #[ORM\Column(type: "string", length: 500, nullable: true)]
    private ?string $FOTOGRAFIA = null;

    #[ORM\Column(type: "datetime", nullable: true)]
    private ?\DateTimeInterface $FECHA_NACIMIENTO = null;
    
    public function getId(): ?int { return $this->ID; } 
    public function setId(?int $ID): self {$this->ID = $ID; return $this; } 
    public function getNombre(): ?string { return $this->NOMBRE; } 
    public function setNombre(string $NOMBRE): self {$this->NOMBRE = $NOMBRE; return $this; } 
    public function getNombreComplemento(): ?string { return $this->NOMBRE_COMPLEMENTO; } 
    public function setNombreComplemento(?string $NOMBRE_COMPLEMENTO): self {$this->NOMBRE_COMPLEMENTO = $NOMBRE_COMPLEMENTO; return $this; } 
    public function getApellido_1(): ?string { return $this->APELLIDO_1; } 
    public function setApellido_1(?string $APELLIDO_1): self {$this->APELLIDO_1 = $APELLIDO_1; return $this; } 
    public function getApellido_2(): ?string { return $this->APELLIDO_2; } 
    public function setApellido_2(?string $APELLIDO_2): self {$this->APELLIDO_2 = $APELLIDO_2; return $this; } 
    public function isActivo(): bool { return (bool)$this->ACTIVO; } 
    public function setActivo(bool $ACTIVO): self {$this->ACTIVO = $ACTIVO; return $this; } 
    public function getFotografia(): ?string { return $this->FOTOGRAFIA; } 
    public function setFotografia(?string $FOTOGRAFIA): self {$this->FOTOGRAFIA = $FOTOGRAFIA; return $this; } 
    public function getFechaNacimiento(): ?\DateTimeInterface { return $this->FECHA_NACIMIENTO; } 
    public function setFechaNacimiento(?\DateTimeInterface $FECHA_NACIMIENTO): self {$this->FECHA_NACIMIENTO = $FECHA_NACIMIENTO; return $this; }
}
