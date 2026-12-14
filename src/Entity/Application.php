<?php

namespace App\Entity;

use App\Repository\ApplicationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ApplicationRepository::class)]
class Application
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $institution = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $pic = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $technology = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $category = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $technologyVersion = null;

    #[ORM\Column(length: 50)]
    private ?string $status = null;

    // Server Live
    #[ORM\Column(length: 500, nullable: true)]
    private ?string $serverLive = null;

    // Server Development
    #[ORM\Column(length: 500, nullable: true)]
    private ?string $serverDev = null;

    // Riwayat Pengerjaan
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $workHistory = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getInstitution(): ?string
    {
        return $this->institution;
    }

    public function setInstitution(?string $institution): static
    {
        $this->institution = $institution;
        return $this;
    }

    public function getPic(): ?string
    {
        return $this->pic;
    }

    public function setPic(?string $pic): static
    {
        $this->pic = $pic;
        return $this;
    }

    public function getTechnology(): ?string
    {
        return $this->technology;
    }

    public function setTechnology(?string $technology): static
    {
        $this->technology = $technology;
        return $this;
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(?string $category): static
    {
        $this->category = $category;
        return $this;
    }

    public function getTechnologyVersion(): ?string
    {
        return $this->technologyVersion;
    }

    public function setTechnologyVersion(?string $technologyVersion): static
    {
        $this->technologyVersion = $technologyVersion;
        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;
        return $this;
    }

    public function getServerLive(): ?string
    {
        return $this->serverLive;
    }

    public function setServerLive(?string $serverLive): static
    {
        $this->serverLive = $serverLive;
        return $this;
    }

    public function getServerDev(): ?string
    {
        return $this->serverDev;
    }

    public function setServerDev(?string $serverDev): static
    {
        $this->serverDev = $serverDev;
        return $this;
    }

    public function getWorkHistory(): ?string
    {
        return $this->workHistory;
    }

    public function setWorkHistory(?string $workHistory): static
    {
        $this->workHistory = $workHistory;
        return $this;
    }
}
