<?php
// src/Entity/Gol.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: "App\Repository\GolRepository")]
#[ORM\Table(name: "gol")]
class Gol
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $ID = null;

    #[ORM\Column(type: "integer")]
    private int $JUGADOR_ID;

    #[ORM\Column(type: "integer")]
    private int $PARTIDO_ID;

    #[ORM\Column(type: "datetime")]
    private ?\DateTimeInterface $FECHA_HORA = null;

    #[ORM\Column(type: "boolean", options: ["default" => 1])]
    private bool $ACTIVO = true;

    public function getId(): ?int { return $this->ID; }
    public function getJugadorId(): int { return $this->JUGADOR_ID; }
    public function setJugadorId(int $JUGADOR_ID): self { $this->JUGADOR_ID = $JUGADOR_ID; return $this; }
    public function getPartidoId(): int { return $this->PARTIDO_ID; }
    public function setPartidoId(int $PARTIDO_ID): self { $this->PARTIDO_ID = $PARTIDO_ID; return $this; }
    public function getFechaHora(): ?\DateTimeInterface { return $this->FECHA_HORA; }
    public function setFechaHora(\DateTimeInterface $FECHA_HORA): self { $this->FECHA_HORA = $FECHA_HORA; return $this; }
    public function isActivo(): bool { return $this->ACTIVO; }
    public function setActivo(bool $ACTIVO): self { $this->ACTIVO = $ACTIVO; return $this; }
}
