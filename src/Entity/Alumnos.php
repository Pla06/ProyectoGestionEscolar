<?php

namespace App\Entity;

use App\Repository\AlumnosRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AlumnosRepository::class)]
class Alumnos
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $nombre = null;

    #[ORM\Column(length: 75)]
    private ?string $apellidos = null;

    #[ORM\Column(length: 50)]
    private ?string $correo = null;

    #[ORM\Column]
    private ?\DateTime $fechaNacimiento = null;

    #[ORM\Column]
    private ?bool $estado = null;

    /**
     * @var Collection<int, Notas>
     */
    #[ORM\OneToMany(targetEntity: Notas::class, mappedBy: 'idAlumno')]
    private Collection $obtiene;

    #[ORM\ManyToOne(inversedBy: 'tiene')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Cursos $cursos = null;

    public function __construct()
    {
        $this->obtiene = new ArrayCollection();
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

    public function getFechaNacimiento(): ?\DateTime
    {
        return $this->fechaNacimiento;
    }

    public function setFechaNacimiento(\DateTime $fechaNacimiento): static
    {
        $this->fechaNacimiento = $fechaNacimiento;

        return $this;
    }

    public function isEstado(): ?bool
    {
        return $this->estado;
    }

    public function setEstado(bool $estado): static
    {
        $this->estado = $estado;

        return $this;
    }

    /**
     * @return Collection<int, Notas>
     */
    public function getObtiene(): Collection
    {
        return $this->obtiene;
    }

    public function addObtiene(Notas $obtiene): static
    {
        if (!$this->obtiene->contains($obtiene)) {
            $this->obtiene->add($obtiene);
            $obtiene->setIdAlumno($this);
        }

        return $this;
    }

    public function removeObtiene(Notas $obtiene): static
    {
        if ($this->obtiene->removeElement($obtiene)) {
            // set the owning side to null (unless already changed)
            if ($obtiene->getIdAlumno() === $this) {
                $obtiene->setIdAlumno(null);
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
}
