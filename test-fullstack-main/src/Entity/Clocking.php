<?php

declare(strict_types = 1);

namespace App\Entity;

use App\Repository\ClockingRepository;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;


#[ORM\Entity(repositoryClass: ClockingRepository::class)]
class Clocking
{

    #[ORM\ManyToOne(inversedBy: 'clockings')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User               $clockingUser = null;
    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?DateTimeInterface  $date         = null;
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int                $id           = null;
    #[Assert\Count(min: 1, minMessage: 'Un pointage doit contenir au moins une ligne (chantier + durée).')]
    #[Assert\Valid]
    #[ORM\OneToMany(targetEntity: ClockingLine::class, mappedBy: 'clocking', cascade: ['persist'], orphanRemoval: true)]
    private Collection          $lines;

    public function __construct()
    {
        $this->lines = new ArrayCollection();
    }

    public function addLine(ClockingLine $line) : static
    {
        if(!$this->lines->contains($line)) {
            $this->lines->add($line);
            $line->setClocking($this);
        }

        return $this;
    }

    public function getClockingUser() : ?User
    {
        return $this->clockingUser;
    }

    public function setClockingUser(?User $clockingUser) : static
    {
        $this->clockingUser = $clockingUser;

        return $this;
    }

    public function getDate() : ?DateTimeInterface
    {
        return $this->date;
    }

    public function setDate(?DateTimeInterface $date) : void
    {
        $this->date = $date;
    }

    public function getId() : ?int
    {
        return $this->id;
    }

    /**
     * @return Collection<int, ClockingLine>
     */
    public function getLines() : Collection
    {
        return $this->lines;
    }

    public function removeLine(ClockingLine $line) : static
    {
        if($this->lines->removeElement($line)) {
            if($line->getClocking() === $this) {
                $line->setClocking(null);
            }
        }

        return $this;
    }
}
