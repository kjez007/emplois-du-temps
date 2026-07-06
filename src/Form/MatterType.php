<?php

namespace App\Form;

use App\Entity\Matter;
use App\Entity\Student;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MatterType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $isEdit = $builder->getData() && $builder->getData()->getId();
        
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom de la matière',
                'attr' => [
                    'placeholder' => 'Ex: Mathématiques, Physique...',
                    'class' => 'form-control'
                ]
            ])
            ->add('schedule', TimeType::class, [
                'label' => 'Horaire',
                'widget' => 'single_text',
                'attr' => [
                    'class' => 'form-control'
                ]
            ])
            ->add('professorName', TextType::class, [
                'label' => 'Nom du professeur',
                'attr' => [
                    'placeholder' => 'Ex: M. Dupont, Mme. Martin...',
                    'class' => 'form-control'
                ]
            ])
            ->add('totalSessions', IntegerType::class, [
                'label' => 'Nombre total de séances',
                'attr' => [
                    'min' => 1,
                    'placeholder' => 'Ex: 12',
                    'class' => 'form-control'
                ]
            ])
            ->add('currentSession', IntegerType::class, [
                'label' => 'Numéro de la séance actuelle',
                'attr' => [
                    'min' => 1,
                    'placeholder' => 'Ex: 3',
                    'class' => 'form-control'
                ]
            ])
            ->add('dayOfWeek', ChoiceType::class, [
                'label' => 'Jour de la séance',
                'choices' => [
                    'Lundi' => 'Lundi',
                    'Mardi' => 'Mardi',
                    'Mercredi' => 'Mercredi',
                    'Jeudi' => 'Jeudi',
                    'Vendredi' => 'Vendredi',
                    'Samedi' => 'Samedi',
                    'Dimanche' => 'Dimanche',
                ],
                'placeholder' => 'Sélectionnez un jour',
                'attr' => [
                    'class' => 'form-control'
                ]
            ])
            ->add('student', EntityType::class, [
                'label' => 'Étudiant',
                'class' => Student::class,
                'choice_label' => 'fullName',
                'placeholder' => 'Sélectionnez un étudiant',
                'attr' => [
                    'class' => 'form-control'
                ]
            ])
            ->add('save', SubmitType::class, [
                'label' => $isEdit ? 'Mettre à jour' : 'Ajouter la matière',
                'attr' => [
                    'class' => $isEdit ? 'btn btn-warning btn-lg px-5' : 'btn btn-primary btn-lg px-5'
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Matter::class,
        ]);
    }
}
