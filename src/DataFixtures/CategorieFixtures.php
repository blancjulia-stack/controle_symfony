<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategorieFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Les valeurs demandées par ton professeur
        $nomsCategories = ['Incident', 'Panne', 'Evolution', 'Anomalie', 'Information'];

        foreach ($nomsCategories as $nom) {
            $categorie = new Categorie();
            $categorie->setLibelle($nom); 

            $manager->persist($categorie);
        }

        $manager->flush();
    }
}