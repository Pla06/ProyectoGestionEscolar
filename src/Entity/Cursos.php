<?php

namespace App\Entity;

use App\Repository\CursosRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CursosRepository::class)]
class Cursos
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 75)]
    private ?string $nombreCurso = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $descripcion = null;

    #[ORM\Column]
    private ?\DateTime $anyoAcademico = null;

    /**
     * @var Collection<int, Alumnos>
     */
    #[ORM\OneToMany(targetEntity: Alumnos::class, mappedBy: 'cursos')]
    private Collection $tiene;

    /**
     * @var Collection<int, Asignaturas>
     */
    #[ORM\OneToMany(targetEntity: Asignaturas::class, mappedBy: 'cursos')]
    private Collection $incluye;

    /**
     * @var Collection<int, Profesores>
     */
    #[ORM\ManyToMany(targetEntity: Profesores::class, mappedBy: 'imparte')]
    private Collection $profesores;

    public function __construct()
    {
        $this->tiene = new ArrayCollection();
        $this->incluye = new ArrayCollection();
        $this->profesores = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombreCurso(): ?string
    {
        return $this->nombreCurso;
    }

    public function setNombreCurso(string $nombreCurso): static
    {
        $this->nombreCurso = $nombreCurso;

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

    public function getAnyoAcademico(): ?\DateTime
    {
        return $this->anyoAcademico;
    }

    public function setAnyoAcademico(\DateTime $anyoAcademico): static
    {
        $this->anyoAcademico = $anyoAcademico;

        return $this;
    }

    /**
     * @return Collection<int, Alumnos>
     */
    public function getTiene(): Collection
    {
        return $this->tiene;
    }

    public function addTiene(Alumnos $tiene): static
    {
        if (!$this->tiene->contains($tiene)) {
            $this->tiene->add($tiene);
            $tiene->setCursos($this);
        }

        return $this;
    }

    public function removeTiene(Alumnos $tiene): static
    {
        if ($this->tiene->removeElement($tiene)) {
            // set the owning side to null (unless already changed)
            if ($tiene->getCursos() === $this) {
                $tiene->setCursos(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Asignaturas>
     */
    public function getIncluye(): Collection
    {
        return $this->incluye;
    }

    public function addIncluye(Asignaturas $incluye): static
    {
        if (!$this->incluye->contains($incluye)) {
            $this->incluye->add($incluye);
            $incluye->setCursos($this);
        }

        return $this;
    }

    public function removeIncluye(Asignaturas $incluye): static
    {
        if ($this->incluye->removeElement($incluye)) {
            // set the owning side to null (unless already changed)
            if ($incluye->getCursos() === $this) {
                $incluye->setCursos(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Profesores>
     */
    public function getProfesores(): Collection
    {
        return $this->profesores;
    }

    public function addProfesore(Profesores $profesore): static
    {
        if (!$this->profesores->contains($profesore)) {
            $this->profesores->add($profesore);
            $profesore->addImparte($this);
        }

        return $this;
    }

    public function removeProfesore(Profesores $profesore): static
    {
        if ($this->profesores->removeElement($profesore)) {
            $profesore->removeImparte($this);
        }

        return $this;
    }
}
