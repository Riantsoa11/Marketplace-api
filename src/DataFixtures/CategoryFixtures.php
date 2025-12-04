<?php

namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategoryFixtures extends Fixture
{
    public const CATEGORY_REFS = [];

    public function load(ObjectManager $manager): void
    {
        $categories = [
            ['name' => 'Informatique', 'description' => 'Matériel, ordinateurs, accessoires'],
            ['name' => 'Maison', 'description' => 'Décoration et meubles'],
            ['name' => 'Sport', 'description' => 'Équipements sportifs'],
        ];

        foreach ($categories as $i => $cat) {
            $category = new Category();
            $category->setName($cat['name']);
            $category->setDescription($cat['description']);

            $manager->persist($category);
            $this->addReference('category_'.$i, $category);
        }

        $manager->flush();
    }
}
