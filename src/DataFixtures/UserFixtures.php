<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher)
    {}

    public function load(ObjectManager $manager): void
    {
        $usersData = [
            ['email' => 'admin@example.com', 'password' => 'password', 'roles' => ['ROLE_ADMIN']],
            ['email' => 'user1@example.com', 'password' => 'password', 'roles' => ['ROLE_USER']],
            ['email' => 'user2@example.com', 'password' => 'password', 'roles' => ['ROLE_USER']],
        ];

        foreach ($usersData as $data) {
            $user = new User();
            $user->setEmail($data['email']);
            $user->setRoles($data['roles']);
            $user->setCreatedAt(new \DateTimeImmutable());

            // Mot de passe HASHÉ
            $hashed = $this->hasher->hashPassword($user, $data['password']);
            $user->setPassword($hashed);

            $manager->persist($user);
        }

        $manager->flush();
    }
}
