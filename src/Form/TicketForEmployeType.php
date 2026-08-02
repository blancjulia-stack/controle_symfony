<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Etat;
use App\Entity\Ticket;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TicketForEmployeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('auteur', TextType::class, [
                'disabled' => true,
                'label' => 'Auteur',
            ])
            ->add('description', TextareaType::class, [
                'disabled' => true,
                'label' => 'Description',
                'attr' => [
                    'rows' => 5,
                ],
            ])
            ->add('etat', EntityType::class, [

                'class' => Etat::class,
                'choice_label' => 'etat',
                'choice_value' => 'etat',
                'mapped' => false,
                'label' => 'Nouvel état',
            ])
            ->add('responsable', TextType::class, [
                'disabled' => true,
                'label' => 'Responsable',
            ])
            ->add('categorie', EntityType::class, [
                'disabled' => true,
                'class' => Categorie::class,
                'choice_label' => 'libelle',
                'label' => 'Catégorie',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('dateCloture', \Symfony\Component\Form\Extension\Core\Type\DateTimeType::class, [
                'disabled' => true,
                'widget' => 'single_text',
                'label' => 'Date de clôture',
                'required' => false,

            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Ticket::class,
        ]);
    }
}
