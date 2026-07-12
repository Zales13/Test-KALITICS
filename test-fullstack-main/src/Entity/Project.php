<?php

declare(strict_types = 1);

namespace App\Entity;

use App\Repository\ProjectRepository;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ProjectRepository::class)]
class Project
{

    #[ORM\Column(length: 255)]
    private ?string            $address       = null;
    #[ORM\OneToMany(targetEntity: ClockingLine::class, mappedBy: 'clockingProject', orphanRemoval: true)]
    private Collection         $clockingLines;
    #[Assert\GreaterThan(propertyPath: 'dateStart')]
    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?DateTimeInterface $dateEnd   = null;
    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?DateTimeInterface $dateStart = null;
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int               $id        = null;
    #[ORM\Column(length: 255)]
    private ?string            $name      = null;

    public function __construct()
    {
        $this->clockingLines = new ArrayCollection();
    }

    public function addClockingLine(ClockingLine $clockingLine) : static
    {
        if(!$this->clockingLines->contains($clockingLine)) {
            $this->clockingLines->add($clockingLine);
            $clockingLine->setClockingProject($this);
        }

        return $this;
    }

    public function getAddress() : ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address) : void
    {
        $this->address = $address;
    }

    /**
     * @return Collection<int, ClockingLine>
     */
    public function getClockingLines() : Collection
    {
        return $this->clockingLines;
    }

    public function getDateEnd() : ?DateTimeInterface
    {
        return $this->dateEnd;
    }

    public function setDateEnd(?DateTimeInterface $dateEnd) : void
    {
        $this->dateEnd = $dateEnd;
    }

    public function getDateStart() : ?DateTimeInterface
    {
        return $this->dateStart;
    }

    public function setDateStart(?DateTimeInterface $dateStart) : void
    {
        $this->dateStart = $dateStart;
    }

    public function getId() : ?int
    {
        return $this->id;
    }

    public function getName() : ?string
    {
        return $this->name;
    }

    public function setName(string $name) : static
    {
        $this->name = $name;

        return $this;
    }

    public function removeClockingLine(ClockingLine $clockingLine) : static
    {
        if($this->clockingLines->removeElement($clockingLine)) {
            // set the owning side to null (unless already changed)
            if($clockingLine->getClockingProject() === $this) {
                $clockingLine->setClockingProject(null);
            }
        }

        return $this;
    }
}
