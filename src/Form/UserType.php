<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
{
    $builder
        ->add('email')
        ->add('roles', ChoiceType::class, [
            'choices' => [
                'Utilisateur' => 'ROLE_USER',
                'Employe'=>'ROLE_EMPLOYE',
                'Administrateur' => 'ROLE_ADMIN',

            ],
            'expanded' => true,  
            'multiple' => false,  
            'label' => 'Rôles',
            'getter' => function (User $user): ?string {
        return $user->getRoles()[0] ?? null;
    },
    'setter' => function (User $user, ?string $role): void {
        $user->setRoles($role ? [$role] : []);
    },
        ])
       ->add('password', PasswordType::class, [
        'label' => 'Nouveau mot de passe',
        'constraints' => [
            new NotBlank(
                message: 'Le mot de passe ne peut pas être vide.'
            ),
            new Length(
                min: 8,
                max: 25,
                minMessage: 'Le mot de passe doit contenir au moins {{ limit }} caractères.',
                maxMessage: 'Le mot de passe ne peut pas dépasser {{ limit }} caractères.'
            ),
            new Regex(
                pattern: '/[#?!@$%^&*-]/',
                message: 'Le mot de passe doit contenir au moins un caractère spécial (#?!@$%^&*-).'
            ),
        ],
    ])
;
}

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
