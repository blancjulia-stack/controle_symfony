<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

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
    'mapped' => false,
    'required' => true,
    'label' => 'Nouveau mot de passe',
    'attr' => ['placeholder' => 'Laisser vide pour ne pas changer'],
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
