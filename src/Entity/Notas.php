<?php

namespace App\Entity;

use App\Repository\NotasRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: NotasRepository::class)]
class Notas
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?float $nota = null;

    #[ORM\Column]
    private ?\DateTime $fechaEvaluacion = null;

    #[ORM\Column]
    private ?\DateTime $periodoAcademico = null;

    #[ORM\ManyToOne(inversedBy: 'evalua')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Asignaturas $idAsignatura = null;

    #[ORM\ManyToOne(inversedBy: 'obtiene')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Alumnos $idAlumno = null;

    #[ORM\ManyToOne(inversedBy: 'obtiene')]
    #[ORM\JoinColumn(nullable: false)]
    
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNota(): ?float
    {
        return $this->nota;
    }

    public function setNota(float $nota): static
    {
        $this->nota = $nota;

        return $this;
    }

    public function getFechaEvaluacion(): ?\DateTime
    {
        return $this->fechaEvaluacion;
    }

    public function setFechaEvaluacion(\DateTime $fechaEvaluacion): static
    {
        $this->fechaEvaluacion = $fechaEvaluacion;

        return $this;
    }

    public function getPeriodoAcademico(): ?\DateTime
    {
        return $this->periodoAcademico;
    }

    public function setPeriodoAcademico(\DateTime $periodoAcademico): static
    {
        $this->periodoAcademico = $periodoAcademico;

        return $this;
    }

    public function getIdAsignatura(): ?Asignaturas
    {
        return $this->idAsignatura;
    }

    public function setIdAsignatura(?Asignaturas $idAsignatura): static
    {
        $this->idAsignatura = $idAsignatura;

        return $this;
    }

    public function getIdAlumno(): ?Alumnos
    {
        return $this->idAlumno;
    }

    public function setIdAlumno(?Alumnos $idAlumno): static
    {
        $this->idAlumno = $idAlumno;

        return $this;
    }
}
