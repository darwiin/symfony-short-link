<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
        public function __construct(private UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $manager): void
    {
        // Admin user
        $admin = new User();
        $admin->setEmail('admin@jwt.local');
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        $admin->setRoles(['ROLE_ADMIN', 'ROLE_USER']);
        $manager->persist($admin);

        // Regular user
        $user = new User();
        $user->setEmail('user@jwt.local'); 
        $user->setPassword($this->hasher->hashPassword($user, 'user123'));
        $user->setRoles(['ROLE_USER']);
        $manager->persist($user);

        // Guest user (lecture seule)
        $guest = new User();
        $guest->setEmail('guest@jwt.local');
        $guest->setPassword($this->hasher->hashPassword($guest, 'guest123'));
        $guest->setRoles(['ROLE_GUEST']);
        $manager->persist($guest);

        $manager->flush();
    }


}
