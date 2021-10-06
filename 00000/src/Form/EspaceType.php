<?php

namespace App\Form;

use App\Entity\Espace;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;


class EspaceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('etiquette_espace')
            ->add('type_espace')
            ->add('dimension_espace')
            ->add('image_espace',FileType::class)/*,[
                'label' => false,
                'multiple' => true,
                'mapped' => false,
                'required' => false]*/
            ->add('statut_espace')
            ->add('description_espace')
            ->add('agence')
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Espace::class,
        ]);
    }
}
