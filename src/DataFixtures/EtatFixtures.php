<?php

namespace App\DataFixtures;

use App\Entity\Etat;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class EtatFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Les valeurs demandées par ton professeur
        $nomsEtat = ['Nouveau', 'Ouvert', 'Resolu', 'Ferme', ];

        foreach ($nomsEtat as $nom) {
            $etat = new Etat();
            $etat->setEtat($nom); 

            $manager->persist($etat);
        }

        $manager->flush();
    }
}