<?php

namespace App\Entity;

use App\Repository\AsignaturasRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AsignaturasRepository::class)]
class Asignaturas
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 75)]
    private ?string $nombreAsignatura = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $descripcion = null;

    /**
     * @var Collection<int, Notas>
     */
    #[ORM\OneToMany(targetEntity: Notas::class, mappedBy: 'idAsignatura')]
    private Collection $evalua;

    #[ORM\ManyToOne(inversedBy: 'incluye')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Cursos $cursos = null;

    #[ORM\ManyToOne(inversedBy: 'ensenya')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Profesores $profesores = null;

    public function __construct()
    {
        $this->obtiene = new ArrayCollection();
        $this->evalua = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombreAsignatura(): ?string
    {
        return $this->nombreAsignatura;
    }

    public function setNombreAsignatura(string $nombreAsignatura): static
    {
        $this->nombreAsignatura = $nombreAsignatura;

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

    /**
     * @return Collection<int, Notas>
     */
    public function getEvalua(): Collection
    {
        return $this->evalua;
    }

    public function addEvalua(Notas $evalua): static
    {
        if (!$this->evalua->contains($evalua)) {
            $this->evalua->add($evalua);
            $evalua->setIdAsignatura($this);
        }

        return $this;
    }

    public function removeEvalua(Notas $evalua): static
    {
        if ($this->evalua->removeElement($evalua)) {
            // set the owning side to null (unless already changed)
            if ($evalua->getIdAsignatura() === $this) {
                $evalua->setIdAsignatura(null);
            }
        }

        return $this;
    }

    public function getCursos(): ?Cursos
    {
        return $this->cursos;
    }

    public function setCursos(?Cursos $cursos): static
    {
        $this->cursos = $cursos;

        return $this;
    }

    public function getProfesores(): ?Profesores
    {
        return $this->profesores;
    }

    public function setProfesores(?Profesores $profesores): static
    {
        $this->profesores = $profesores;

        return $this;
    }
}
