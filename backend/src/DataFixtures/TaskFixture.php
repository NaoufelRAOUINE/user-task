<?php

namespace App\DataFixtures;

use App\Entity\Task;
use App\Enum\TaskStatus; // ⚠️ adapte selon ton namespace
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use App\DataFixtures\UserFixture;
use App\Entity\User;
use App\Enum\TaskPriority;

class TaskFixture extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        for ($i = 0; $i < 100; $i++) {
            $task = new Task();
            $task->setTitle($faker->sentence(3));
            $task->setDescription($faker->paragraph());
            $task->setStatus($faker->randomElement(TaskStatus::cases()));
            $task->setPriority($faker->randomElement(TaskPriority::cases()));

            // On récupère un user existant via les références
            $randomUserIndex = $faker->numberBetween(0, 99);
            $user = $this->getReference(UserFixture::USER_REFERENCE . $randomUserIndex, User::class);
            $task->setUser($user);

            $manager->persist($task);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        // TaskFixture doit attendre UserFixture
        return [
            UserFixture::class,
        ];
    }
}
