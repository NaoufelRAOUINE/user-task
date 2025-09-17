<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\User;
use Faker\Factory;


class UserFixture extends Fixture
{
    public const USER_REFERENCE = 'user_';

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $users = [];
        // Création de 100 utilisateurs
        for ($i = 0; $i < 100; $i++) {
            $user = new User();
            $user->setEmail($faker->unique()->email);
            $user->setPassword($faker->password(20, 30));
            $user->setFirstName($faker->firstName);
            $user->setLastName($faker->lastName);
            $roles = [$faker->randomElement(['ROLE_ADMIN', 'ROLE_USER'])];;
            // S'assurer que ROLE_USER est présent
            if (!in_array('ROLE_USER', $roles)) {
                $roles[] = 'ROLE_USER';
            }
            $user->setRoles($roles);

            $manager->persist($user);
            // On stocke une référence pour les autres fixtures
            $this->addReference(self::USER_REFERENCE . $i, $user);
        }


        $manager->flush();
    }
}
