<?php
// src/Entity/Incidencia.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: "App\Repository\IncidenciaRepository")]
#[ORM\Table(name: "incidencia")]
class Incidencia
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

    #[ORM\Column(type: "datetime", nullable: true)]
    private ?\DateTimeInterface $FECHA_HORA_SUSPENCION = null;

    #[ORM\Column(type: "integer")]
    private int $TIPO_ID;

    #[ORM\Column(type: "string", length: 1000, nullable: true)]
    private ?string $DETALLE = null;

    #[ORM\Column(type: "boolean", options: ["default" => 1])]
    private bool $ACTIVO = true;

    public function getId(): ?int { return $this->ID; }
    public function getJugadorId(): int { return $this->JUGADOR_ID; }
    public function setJugadorId(int $JUGADOR_ID): self { $this->JUGADOR_ID = $JUGADOR_ID; return $this; }
    public function getPartidoId(): int { return $this->PARTIDO_ID; }
    public function setPartidoId(int $PARTIDO_ID): self { $this->PARTIDO_ID = $PARTIDO_ID; return $this; }
    public function getFechaHora(): ?\DateTimeInterface { return $this->FECHA_HORA; }
    public function setFechaHora(\DateTimeInterface $FECHA_HORA): self { $this->FECHA_HORA = $FECHA_HORA; return $this; }
    public function getFechaHoraSuspencion(): ?\DateTimeInterface { return $this->FECHA_HORA_SUSPENCION; }
    public function setFechaHoraSuspencion(?\DateTimeInterface $FECHA_HORA_SUSPENCION): self { $this->FECHA_HORA_SUSPENCION = $FECHA_HORA_SUSPENCION; return $this; }
    public function getTipoId(): int { return $this->TIPO_ID; }
    public function setTipoId(int $TIPO_ID): self { $this->TIPO_ID = $TIPO_ID; return $this; }
    public function getDetalle(): ?string { return $this->DETALLE; }
    public function setDetalle(?string $DETALLE): self { $this->DETALLE = $DETALLE; return $this; }
    public function isActivo(): bool { return $this->ACTIVO; }
    public function setActivo(bool $ACTIVO): self { $this->ACTIVO = $ACTIVO; return $this; }
}
