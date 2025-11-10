<?php

namespace App\Form;

use App\Entity\Alumnos;
use App\Entity\Asignaturas;
use App\Entity\Notas;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class NotasType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nota')
            ->add('fechaEvaluacion')
            ->add('periodoAcademico')
            ->add('idAsignatura', EntityType::class, [
                'class' => Asignaturas::class,
                'choice_label' => 'id',
            ])
            ->add('idAlumno', EntityType::class, [
                'class' => Alumnos::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Notas::class,
        ]);
    }
}
