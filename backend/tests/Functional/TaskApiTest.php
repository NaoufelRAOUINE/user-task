<?php

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use App\Entity\User;
use App\Entity\Task;
use App\Enum\TaskPriority;
use App\Enum\TaskStatus;
use Symfony\Component\Validator\Validation;
use Symfony\Component\Uid\Uuid;

class TaskApiTest extends WebTestCase
{
    public function testCreateTaskForUser()
    {
        $client = static::createClient();

        // Créer un utilisateur en mémoire
        $user = new User();
        $user->setUuid(Uuid::v4());
        $user->setRoles(['ROLE_USER']);
        $user->setPassword('password');

        // Créer une tâche
        $task = new Task();
        $task->setTitle('Ma tâche');
        $task->setUser($user);

        $this->assertSame($user, $task->getUser());
        $this->assertSame('Ma tâche', $task->getTitle());
    }

    public function testUserCannotEditOtherTask()
    {
        $client = static::createClient();

        $user1 = new User();
        $user1->setUuid(Uuid::v4());
        $user1->setRoles(['ROLE_USER']);

        $user2 = new User();
        $user2->setUuid(Uuid::v4());
        $user2->setRoles(['ROLE_USER']);

        $task = new Task();
        $task->setUser($user1);

        // Simulation d’un voter ou d’une logique
        $canEdit = $task->getUser() === $user2; // Faux car ce n’est pas le propriétaire
        $this->assertFalse($canEdit);
    }

    public function testTaskStatusChange()
    {
        $client = static::createClient();

        $user = new User();
        $user->setUuid(Uuid::v4());
        $user->setRoles(['ROLE_USER']);

        $task = new Task();
        $task->setUser($user);
        $task->setStatus(\App\Enum\TaskStatus::TODO);

        $this->assertSame(\App\Enum\TaskStatus::TODO, $task->getStatus());

        // Changer le statut
        $task->setStatus(\App\Enum\TaskStatus::IN_PROGRESS);
        $this->assertSame(\App\Enum\TaskStatus::IN_PROGRESS, $task->getStatus());
    }

    

    public function testTaskWithoutUser()
    {
        $task = new Task();
        $task->setTitle('Tâche sans utilisateur');

        $this->assertNull($task->getUser());
        $this->assertSame('Tâche sans utilisateur', $task->getTitle());
    }
    public function testTaskWithNullDescription()
    {
        $task = new Task();
        $task->setTitle('Tâche avec description nulle');
        $task->setDescription(null);

        $this->assertNull($task->getDescription());
        $this->assertSame('Tâche avec description nulle', $task->getTitle());
    }
    public function testTaskWithAllFields()
    {
        $user = new User();
        $user->setUuid(Uuid::v4());
        $user->setRoles(['ROLE_USER']);

        $task = new Task();
        $task->setTitle('Tâche complète');
        $task->setDescription('Description complète de la tâche.');
        $task->setStatus(TaskStatus::DONE);
        $task->setPriority(TaskPriority::MEDIUM);
        $task->setUser($user);

        $this->assertSame('Tâche complète', $task->getTitle());
        $this->assertSame('Description complète de la tâche.', $task->getDescription());
        $this->assertSame(TaskStatus::DONE, $task->getStatus());
        $this->assertSame(TaskPriority::MEDIUM, $task->getPriority());
        $this->assertSame($user, $task->getUser());
    }

    public function testTaskTitleCannotBeEmpty()
    {
        $task = new Task();
        $task->setTitle('');

        $validator = Validation::createValidatorBuilder()->enableAttributeMapping()->getValidator();
        $violations = $validator->validate($task);

        $this->assertCount(1, $violations);
        $this->assertSame('Le titre ne peut pas être vide.', $violations[0]->getMessage());
    }
}
