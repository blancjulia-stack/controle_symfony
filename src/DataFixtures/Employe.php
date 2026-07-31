<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class Employe extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $employe = new User();
        $employe->setEmail('employe@site.local');
        $employe->setRoles(['ROLE_EMPLOYE']);
        $employe->setPassword(
            $this->passwordHasher->hashPassword($employe, 'employe1')
        );
        
        $manager->persist($employe);
        $manager->flush();
    }
}