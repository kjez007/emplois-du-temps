<?php

namespace App\Entity;

use App\Repository\MatterRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MatterRepository::class)]
#[ORM\Table(name: 'matiere')]
#[ORM\HasLifecycleCallbacks]
class Matter
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(type: 'time')]
    private ?\DateTimeInterface $schedule = null;

    #[ORM\Column(length: 255)]
    private ?string $professorName = null;

    #[ORM\Column]
    private ?int $totalSessions = null;

    #[ORM\Column]
    private ?int $currentSession = null;

    #[ORM\Column(length: 50)]
    private ?string $dayOfWeek = null;

    #[ORM\ManyToOne(inversedBy: 'matters')]
    private ?Student $student = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $updatedAt = null;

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

    public function getSchedule(): ?\DateTimeInterface
    {
        return $this->schedule;
    }

    public function setSchedule(\DateTimeInterface $schedule): static
    {
        $this->schedule = $schedule;

        return $this;
    }

    public function getProfessorName(): ?string
    {
        return $this->professorName;
    }

    public function setProfessorName(string $professorName): static
    {
        $this->professorName = $professorName;

        return $this;
    }

    public function getTotalSessions(): ?int
    {
        return $this->totalSessions;
    }

    public function setTotalSessions(int $totalSessions): static
    {
        $this->totalSessions = $totalSessions;

        return $this;
    }

    public function getCurrentSession(): ?int
    {
        return $this->currentSession;
    }

    public function setCurrentSession(int $currentSession): static
    {
        $this->currentSession = $currentSession;

        return $this;
    }

    public function getDayOfWeek(): ?string
    {
        return $this->dayOfWeek;
    }

    public function setDayOfWeek(string $dayOfWeek): static
    {
        $this->dayOfWeek = $dayOfWeek;

        return $this;
    }

    public function getStudent(): ?Student
    {
        return $this->student;
    }

    public function setStudent(?Student $student): static
    {
        $this->student = $student;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    #[ORM\PrePersist]
    public function setCreatedAtValue(): void
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    #[ORM\PreUpdate]
    public function setUpdatedAtValue(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getProgress(): float
    {
        if ($this->totalSessions === 0) {
            return 0;
        }
        
        return ($this->currentSession / $this->totalSessions) * 100;
    }

    public function getRemainingSessions(): int
    {
        return max(0, $this->totalSessions - $this->currentSession);
    }

    public function getFullInfo(): string
    {
        return sprintf(
            '%s - %s (%s, séance %d/%d)',
            $this->name,
            $this->professorName,
            $this->dayOfWeek,
            $this->currentSession,
            $this->totalSessions
        );
    }
}
