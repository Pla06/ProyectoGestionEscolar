<?php

namespace App\Form;

use App\Entity\Asignaturas;
use App\Entity\Cursos;
use App\Entity\Profesores;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AsignaturasType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nombreAsignatura')
            ->add('descripcion')
            ->add('cursos', EntityType::class, [
                'class' => Cursos::class,
                'choice_label' => 'id',
            ])
            ->add('profesores', EntityType::class, [
                'class' => Profesores::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Asignaturas::class,
        ]);
    }
}
