<?php

namespace App\DataFixtures;

use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use App\DataFixtures\CategoryFixtures;

class ProductFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // Liste de noms de produits FR
        $ProductNames = [
            "Ordinateur portable",
            "Clavier mécanique RGB",
            "Souris sans fil",
            "Casque audio Bluetooth",
            "Écouteurs intra-auriculaires",
            "Chaise de bureau ergonomique",
            "Lampe de chevet LED",
            "Vélo électrique",
            "Tapis de souris gamer",
            "Table basse en bois",
            "Enceinte connectée",
            "Machine à café",
            "Four micro-ondes",
            "Smartphone Android",
            "Montre connectée",
            "Disque dur externe",
            "Bouteille isotherme",
            "Sac à dos de randonnée",
            "Ballon de football",
            "Tondeuse à barbe"
        ];

        for ($i = 0; $i < 20; $i++) {
            $product = new Product();

            // Nom choisi aléatoirement
            $product->setName($ProductNames[array_rand($ProductNames)]);

            // Prix aléatoire en euros
            $product->setPrice($faker->randomFloat(2, 10, 600));

            // Stock réaliste
            $product->setStock($faker->numberBetween(5, 300));

            // Date de création réaliste
            $product->setCreatedAt($faker->dateTimeBetween('-1 year', 'now'));

            // Catégorie aléatoire parmi 0, 1, 2
            $categoryId = rand(0, 2);
            $product->setCategory($this->getReference('category_' . $categoryId));

            $manager->persist($product);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            CategoryFixtures::class,
        ];
    }
}
