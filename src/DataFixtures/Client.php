<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class Client extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $client = new User();
        $client->setEmail('clientclient@site.local');
        $client->setRoles(['ROLE_ADMIN']);
        $client->setPassword(
            $this->passwordHasher->hashPassword($client, 'client1')
        );
        
        $manager->persist($client);
        $manager->flush();
    }
}