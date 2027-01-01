<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use App\Enum\Severite;
use App\Enum\StatutIncident;
use App\Repository\IncidentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: IncidentRepository::class)]
class Incident
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30, unique: true)]
    private ?string $reference = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $resumeCloture = null;

    #[Assert\NotNull]
    #[ORM\Column(enumType: Severite::class)]
    private ?Severite $severite = null;

    #[ORM\Column(enumType: StatutIncident::class)]
    private StatutIncident $statut = StatutIncident::OUVERT;

    #[ORM\Column]
    private ?\DateTimeImmutable $dateOuverture = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $dateCloture = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Utilisateur $createur = null;

    #[ORM\ManyToOne]
    private ?Utilisateur $analyste = null;

    /** @var Collection<int, Alerte> */
    #[ORM\OneToMany(targetEntity: Alerte::class, mappedBy: 'incident')]
    private Collection $alertes;

    public function __construct()
    {
        $this->alertes = new ArrayCollection();
        $this->dateOuverture = new \DateTimeImmutable();
        $this->reference = 'INC-'.date('Ymd').'-'.bin2hex(random_bytes(3));
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getResumeCloture(): ?string
    {
        return $this->resumeCloture;
    }

    public function setResumeCloture(?string $resumeCloture): static
    {
        $this->resumeCloture = $resumeCloture;

        return $this;
    }

    public function getSeverite(): ?Severite
    {
        return $this->severite;
    }

    public function setSeverite(?Severite $severite): static
    {
        $this->severite = $severite;

        return $this;
    }

    public function getStatut(): ?StatutIncident
    {
        return $this->statut;
    }

    public function setStatut(StatutIncident $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getDateOuverture(): ?\DateTimeImmutable
    {
        return $this->dateOuverture;
    }

    public function getDateCloture(): ?\DateTimeImmutable
    {
        return $this->dateCloture;
    }

    public function setDateCloture(?\DateTimeImmutable $dateCloture): static
    {
        $this->dateCloture = $dateCloture;

        return $this;
    }

    public function getCreateur(): ?Utilisateur
    {
        return $this->createur;
    }

    public function setCreateur(?Utilisateur $createur): static
    {
        $this->createur = $createur;

        return $this;
    }

    public function getAnalyste(): ?Utilisateur
    {
        return $this->analyste;
    }

    public function setAnalyste(?Utilisateur $analyste): static
    {
        $this->analyste = $analyste;

        return $this;
    }

    /** @return Collection<int, Alerte> */
    public function getAlertes(): Collection
    {
        return $this->alertes;
    }
}
