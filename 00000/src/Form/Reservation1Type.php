<?php

namespace App\Form;

use App\Entity\Reservation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Form\VisiteurType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Validator\Constraints\Time;

class Reservation1Type extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('dateDebut_reservation', DateType::class, [
                // renders it as a single text box
                'widget' => 'single_text',
                'html5' => false,
                'placeholder' => 'Select a value',
                'format' => 'dd-MM-yyyy',
            ])
            ->add('datefin_reservation', DateType::class, [
                // renders it as a single text box
                'widget' => 'single_text',
                'html5' => false,
                'placeholder' => 'Select a value',
                'format' => 'dd-MM-yyyy',
            ])
            ->add('heureDebut_reservation')
            ->add('heureFin_reservation')
            ->add('statut_reservation')
            ->add('visiteur', VisiteurType::class)
            ->add('espace')
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Reservation::class,
        ]);
    }
}
