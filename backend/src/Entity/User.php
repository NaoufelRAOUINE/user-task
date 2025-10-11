<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use Symfony\Component\Uid\Uuid;


use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Annotation\Groups;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Put;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Patch;



#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_UUID', fields: ['uuid'])]
#[ORM\HasLifecycleCallbacks] // ✅ permet d'utiliser les callbacks automatiques
#[ApiResource(
    operations: [
        // Par défaut, ApiPlatform crée les opérations CRUD classiques
        // (GET, POST, PUT, DELETE, etc.) pour chaque ressource.
        // Ici on les personnalise pour ajouter les groupes de sérialisation
        // et définir des règles de sécurité.
        new Get(
            normalizationContext: ['groups' => [User::GROUP_READ]],
            security: "is_granted('USER_VIEW', object)", // Seul un admin ou l'utilisateur lui-même peut voir un user
            securityMessage: "Vous n'avez pas accès à cette ressource."
        ),
        new GetCollection(
            normalizationContext: ['groups' => [User::GROUP_READ]],
            security: "is_granted('ROLE_ADMIN')", // Seul un admin peut lister les users
            securityMessage: "Vous n'avez pas accès à cette ressource."
        ),
        new Post(
            denormalizationContext: ['groups' => [User::GROUP_WRITE]],
            normalizationContext: ['groups' => [User::GROUP_READ]],
            security: "is_granted('ROLE_ADMIN')", // Seul un admin peut créer un user
            securityMessage: "Vous n'avez pas accès à cette ressource."
        ),
        new Put(
            denormalizationContext: ['groups' => [User::GROUP_WRITE]],
            normalizationContext: ['groups' => [User::GROUP_READ]],
            security: "is_granted('USER_EDIT', object)", // Seul un admin ou l'utilisateur lui-même peut modifier un user
            securityMessage: "Vous n'avez pas accès à cette ressource."
        ),
        new Patch(
            denormalizationContext: ['groups' => [User::GROUP_WRITE]],
            normalizationContext: ['groups' => [User::GROUP_READ]],
            security: "is_granted('USER_EDIT', object)", // Admin ou propriétaire
            securityMessage: "Vous n'avez pas accès à cette ressource."
        ),
        new Delete(
            security: "is_granted('USER_DELETE', object)", // Seul un admin peut supprimer un user
            securityMessage: "Vous n'avez pas accès à cette ressource."
        ),
    ],
    normalizationContext: ['groups' => [User::GROUP_READ]],
    denormalizationContext: ['groups' => [User::GROUP_WRITE]]
)]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    public const GROUP_READ = 'user:read';
    public const GROUP_WRITE = 'user:write';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[ApiProperty(identifier: false)]
    private ?int $id = null; // clé primaire interne, non exposé

    #[ORM\Column(type: 'uuid', unique: true)]
    #[ApiProperty(identifier: true)] // UUID devient l'identifiant exposé en API
    #[Groups([self::GROUP_READ, self::GROUP_WRITE])]
    private ?Uuid $uuid = null;

    #[ORM\Column(length: 255, unique: true)]
    #[Groups([self::GROUP_READ, self::GROUP_WRITE])]
    private ?string $email = null;


    #[ORM\Column(length: 255)]
    #[Groups([self::GROUP_READ, self::GROUP_WRITE])]
    private ?string $firstName = null;

    #[ORM\Column(length: 255)]
    #[Groups([self::GROUP_READ, self::GROUP_WRITE])]
    private ?string $lastName = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    #[Groups([self::GROUP_WRITE])]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    /**
     * @var Collection<int, Task>
     */
    #[ORM\OneToMany(targetEntity: Task::class, mappedBy: 'user', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[Groups([self::GROUP_READ])]
    private Collection $tasks;


    #[ORM\Column(type: 'datetime_immutable')]
    #[Groups([self::GROUP_READ])]
    private \DateTimeImmutable $createdAt;

    #[ORM\ManyToOne(targetEntity: self::class)]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups([self::GROUP_READ])]
    private ?User $createdBy = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    #[Groups([self::GROUP_READ])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\ManyToOne(targetEntity: self::class)]
    #[ORM\JoinColumn(nullable: true)]
    #[Groups([self::GROUP_READ])]
    private ?User $updatedBy = null;

    #[ORM\Column(type: 'boolean')]
    #[Groups([self::GROUP_READ, self::GROUP_WRITE])]
    private bool $isActive = true;

    #[ORM\Column(length: 1024, nullable: true)]
    #[Groups([self::GROUP_READ, self::GROUP_WRITE])]
    private ?string $apiToken = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    #[Groups([self::GROUP_READ])]
    private ?\DateTimeImmutable $apiTokenExpiresAt = null;


    public function __construct()
    {
        $this->uuid = Uuid::v4(); // génère un UUID automatiquement
        $this->tasks = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUuid(): ?Uuid
    {
        return $this->uuid;
    }

    public function setUuid(Uuid $uuid): static
    {
        $this->uuid = $uuid;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->uuid;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    #[\Deprecated]
    public function eraseCredentials(): void
    {
        // @deprecated, to be removed when upgrading to Symfony 8
    }

    /**
     * @return Collection<int, Task>
     */
    public function getTasks(): Collection
    {
        return $this->tasks;
    }

    public function addTask(Task $task): static
    {
        if (!$this->tasks->contains($task)) {
            $this->tasks->add($task);
            $task->setUser($this);
        }

        return $this;
    }

    public function removeTask(Task $task): static
    {
        if ($this->tasks->removeElement($task)) {
            // set the owning side to null (unless already changed)
            if ($task->getUser() === $this) {
                $task->setUser(null);
            }
        }

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }
    #[ORM\PrePersist]
    public function setCreatedAtValue(): void
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }
    public function getCreatedBy(): ?self
    {
        return $this->createdBy;
    }
    public function setCreatedBy(?self $createdBy): static
    {
        $this->createdBy = $createdBy;

        return $this;
    }

    // ✅ Callback exécuté automatiquement AVANT mise à jour
    #[ORM\PreUpdate]
    public function setUpdatedAtValue(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }
    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }
    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }
    public function getUpdatedBy(): ?self
    {
        return $this->updatedBy;
    }
    public function setUpdatedBy(?self $updatedBy): static
    {
        $this->updatedBy = $updatedBy;
        return $this;
    }
    public function isIsActive(): bool
    {
        return $this->isActive;
    }
    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;

        return $this;
    }
    public function getApiToken(): ?string
    {
        return $this->apiToken;
    }
    public function setApiToken(?string $apiToken): static
    {
        $this->apiToken = $apiToken;
        return $this;
    }
    public function getApiTokenExpiresAt(): ?\DateTimeImmutable
    {
        return $this->apiTokenExpiresAt;
    }
    public function setApiTokenExpiresAt(?\DateTimeImmutable $apiTokenExpiresAt): static
    {
        $this->apiTokenExpiresAt = $apiTokenExpiresAt;
        return $this;
    }
}
