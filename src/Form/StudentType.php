<?php

namespace App\Form;

use App\Entity\Student;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\BirthdayType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class StudentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('firstName', TextType::class, [
                'label' => 'Prénom',
                'attr'  => ['placeholder' => 'Ex: Jean', 'class' => 'form-control'],
            ])
            ->add('lastName', TextType::class, [
                'label' => 'Nom',
                'attr'  => ['placeholder' => 'Ex: Dupont', 'class' => 'form-control'],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'attr'  => ['placeholder' => 'jean.dupont@example.com', 'class' => 'form-control'],
            ])
            ->add('birthDate', BirthdayType::class, [
                'label'    => 'Date de naissance',
                'required' => false,
                'widget'   => 'single_text',
                'attr'     => ['class' => 'form-control'],
            ])
            ->add('filiere', ChoiceType::class, [
                'label'    => 'Filière',
                'required' => false,
                'placeholder' => '-- Choisir une filière --',
                'choices'  => [
                    'Genie logiciel'       => 'GL',
                    'RSI'      => 'RSI',
                    'IADB'           => 'IADB',
                    'Génie Civil'        => 'Génie Civil',
                    'Économie'           => 'Économie',
                    'Droit'              => 'Droit',
                    'Médecine'           => 'Médecine',
                    'Lettres Modernes'   => 'Lettres Modernes',
                ],
                'attr' => ['class' => 'form-select'],
            ])
            ->add('save', SubmitType::class, [
                'label' => $options['submit_label'],
                'attr'  => ['class' => 'btn btn-primary mt-3'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'   => Student::class,
            'submit_label' => 'Enregistrer',
        ]);
    }
}
