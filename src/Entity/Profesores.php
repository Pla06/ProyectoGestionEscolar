<?php

namespace App\Entity;

use App\Repository\ProfesoresRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProfesoresRepository::class)]
class Profesores
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $nombre = null;

    #[ORM\Column(length: 75)]
    private ?string $apellidos = null;

    #[ORM\Column(length: 75)]
    private ?string $correo = null;

    #[ORM\Column(length: 50)]
    private ?string $especialidad = null;

    /**
     * @var Collection<int, Cursos>
     */
    #[ORM\ManyToMany(targetEntity: Cursos::class, inversedBy: 'profesores')]
    private Collection $imparte;

    /**
     * @var Collection<int, Asignaturas>
     */
    #[ORM\OneToMany(targetEntity: Asignaturas::class, mappedBy: 'profesores')]
    private Collection $ensenya;

    public function __construct()
    {
        $this->imparte = new ArrayCollection();
        $this->ensenya = new ArrayCollection();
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

    public function getApellidos(): ?string
    {
        return $this->apellidos;
    }

    public function setApellidos(string $apellidos): static
    {
        $this->apellidos = $apellidos;

        return $this;
    }

    public function getCorreo(): ?string
    {
        return $this->correo;
    }

    public function setCorreo(string $correo): static
    {
        $this->correo = $correo;

        return $this;
    }

    public function getEspecialidad(): ?string
    {
        return $this->especialidad;
    }

    public function setEspecialidad(string $especialidad): static
    {
        $this->especialidad = $especialidad;

        return $this;
    }

    /**
     * @return Collection<int, Cursos>
     */
    public function getImparte(): Collection
    {
        return $this->imparte;
    }

    public function addImparte(Cursos $imparte): static
    {
        if (!$this->imparte->contains($imparte)) {
            $this->imparte->add($imparte);
        }

        return $this;
    }

    public function removeImparte(Cursos $imparte): static
    {
        $this->imparte->removeElement($imparte);

        return $this;
    }

    /**
     * @return Collection<int, Asignaturas>
     */
    public function getEnsenya(): Collection
    {
        return $this->ensenya;
    }

    public function addEnsenya(Asignaturas $ensenya): static
    {
        if (!$this->ensenya->contains($ensenya)) {
            $this->ensenya->add($ensenya);
            $ensenya->setProfesores($this);
        }

        return $this;
    }

    public function removeEnsenya(Asignaturas $ensenya): static
    {
        if ($this->ensenya->removeElement($ensenya)) {
            // set the owning side to null (unless already changed)
            if ($ensenya->getProfesores() === $this) {
                $ensenya->setProfesores(null);
            }
        }

        return $this;
    }
}
