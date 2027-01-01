<?php
namespace App\Entity;

use App\Repository\AssetRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AssetRepository::class)]
class Asset
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nomHote = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomHote(): ?string
    {
        return $this->nomHote;
    }

    public function setNomHote(string $nomHote): static
    {
        $this->nomHote = $nomHote;

        return $this;
    }
}
