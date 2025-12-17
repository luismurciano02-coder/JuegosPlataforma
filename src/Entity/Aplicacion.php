<?php

namespace App\Entity;

use App\Repository\AplicacionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AplicacionRepository::class)]
class Aplicacion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nombre = null;

    #[ORM\Column(length: 255)]
    private ?string $tokenApp = null;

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

    public function getTokenApp(): ?string
    {
        return $this->tokenApp;
    }

    public function setTokenApp(string $tokenApp): static
    {
        $this->tokenApp = $tokenApp;

        return $this;
    }
}
