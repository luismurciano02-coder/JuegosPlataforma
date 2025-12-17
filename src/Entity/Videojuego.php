<?php

namespace App\Entity;

use App\Repository\VideojuegoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VideojuegoRepository::class)]
class Videojuego
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nombre = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $descripcion = null;

    #[ORM\Column(length: 255)]
    private ?string $tokenJuego = null;

    #[ORM\Column]
    private ?int $vecesJugado = null;

    #[ORM\ManyToOne]
    private ?Aplicacion $aplicacion = null;

    /**
     * @var Collection<int, Puntuacion>
     */
    #[ORM\OneToMany(targetEntity: Puntuacion::class, mappedBy: 'videojuego')]
    private Collection $puntuacions;

    public function __construct()
    {
        $this->puntuacions = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): static
    {
        $this->nombre = $nombre;

        return $this;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function setDescripcion(string $descripcion): static
    {
        $this->descripcion = $descripcion;

        return $this;
    }

    public function getTokenJuego(): ?string
    {
        return $this->tokenJuego;
    }

    public function setTokenJuego(string $tokenJuego): static
    {
        $this->tokenJuego = $tokenJuego;

        return $this;
    }

    public function getVecesJugado(): ?int
    {
        return $this->vecesJugado;
    }

    public function setVecesJugado(int $vecesJugado): static
    {
        $this->vecesJugado = $vecesJugado;

        return $this;
    }

    public function getAplicacion(): ?Aplicacion
    {
        return $this->aplicacion;
    }

    public function setAplicacion(?Aplicacion $aplicacion): static
    {
        $this->aplicacion = $aplicacion;

        return $this;
    }

    /**
     * @return Collection<int, Puntuacion>
     */
    public function getPuntuacions(): Collection
    {
        return $this->puntuacions;
    }

    public function addPuntuacion(Puntuacion $puntuacion): static
    {
        if (!$this->puntuacions->contains($puntuacion)) {
            $this->puntuacions->add($puntuacion);
            $puntuacion->setVideojuego($this);
        }

        return $this;
    }

    public function removePuntuacion(Puntuacion $puntuacion): static
    {
        if ($this->puntuacions->removeElement($puntuacion)) {
            // set the owning side to null (unless already changed)
            if ($puntuacion->getVideojuego() === $this) {
                $puntuacion->setVideojuego(null);
            }
        }

        return $this;
    }

}
