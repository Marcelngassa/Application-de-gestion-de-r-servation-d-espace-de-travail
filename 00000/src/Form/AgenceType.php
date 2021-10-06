<?php

namespace App\Form;

use App\Entity\Agence;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\FileType;

class AgenceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('nom_agence')
            ->add('ville_agence')
            ->add('quartier_agence')
            ->add('BP_agence')
            ->add('telephone1_agence')
            ->add('telephone2_agence')
            ->add('adresse_mail_agence')
            ->add('superficie_agence')
            ->add('description_agence')
            ->add('image_agence', FileType::class)/*,[
                'label' => false,
                'multiple' => true,
                'mapped' => false,
                'required' => false]*/
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Agence::class,
        ]);
    }
}
