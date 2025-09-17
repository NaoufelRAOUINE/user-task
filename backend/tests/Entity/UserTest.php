<?php

namespace App\Entity;

use App\Entity\User;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Uid\Uuid;


class UserTest extends KernelTestCase
{
    public function testUserEntity(): void
    {
        $user = new User();

        $this->assertInstanceOf(Uuid::class, $user->getUuid());
        $this->assertNotEmpty((string)$user->getUuid());
    }

    public function testUserRoles(): void
    {
        $user = new User();
        $user->setRoles(['ROLE_ADMIN']);

        $this->assertContains('ROLE_ADMIN', $user->getRoles());
        $this->assertContains('ROLE_USER', $user->getRoles(), 'ROLE_USER should be added by default');
    }

    public function testUserPasswordIsHashed(): void
    {
        self::bootKernel();
        $container = static::getContainer();

        $passwordHasher = $container->get(UserPasswordHasherInterface::class);

        $user = new User();
        $plainPassword = 'securepassword123';
        $hashedPassword = $passwordHasher->hashPassword($user, $plainPassword);
        $user->setPassword($hashedPassword);

        // Vérifie que le hash ne correspond pas au mot de passe en clair
        $this->assertNotEquals($plainPassword, $user->getPassword());

        // Vérifie que le mot de passe en clair correspond bien au hash
        $this->assertTrue($passwordHasher->isPasswordValid($user, $plainPassword));
    }
}
