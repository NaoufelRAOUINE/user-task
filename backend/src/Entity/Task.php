<?php

namespace App\Entity;

use App\Repository\TaskRepository;
use App\Enum\TaskStatus;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use App\Enum\TaskPriority;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Serializer\Annotation\Groups;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Put;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Patch;
use App\Entity\User;
use App\State\TaskProcessor;


#[ORM\Entity(repositoryClass: TaskRepository::class)]
#[ApiResource(
    operations: [
        // Par défaut, ApiPlatform crée les opérations CRUD classiques
        // (GET, POST, PUT, DELETE, etc.) pour chaque ressource.
        // Ici on les personnalise pour ajouter les groupes de sérialisation
        // et définir des règles de sécurité.
        new Get(
            normalizationContext: ['groups' => ['task:read']],
            security: "is_granted('POST_VIEW', object)", // Seul un admin ou le propriétaire peut voir une tâche
            securityMessage: "Vous n'avez pas accès à cette ressource."
        ),
        new GetCollection(
            normalizationContext: ['groups' => ['task:read']],
            security: "is_granted('ROLE_USER')", // Seul un admin peut lister les tâches
            securityMessage: "Vous n'avez pas accès à cette ressource."
        ),
        new Post(
            processor: TaskProcessor::class,
            denormalizationContext: ['groups' => ['task:write']],
            normalizationContext: ['groups' => ['task:read']],
            security: "is_granted('ROLE_USER')", // Seul un admin peut créer une tâche
            securityMessage: "Vous n'avez pas accès à cette ressource."
        ),
        new Put(
            denormalizationContext: ['groups' => ['task:write']],
            normalizationContext: ['groups' => ['task:read']],
            security: "is_granted('POST_EDIT', object)", // Seul un admin ou le propriétaire peut modifier une tâche
            securityMessage: "Vous n'avez pas accès à cette ressource."
        ),
        new Patch(
            denormalizationContext: ['groups' => ['task:write']],
            normalizationContext: ['groups' => ['task:read']],
            security: "is_granted('POST_EDIT', object)", // Seul un admin ou le propriétaire peut modifier une tâche
            securityMessage: "Vous n'avez pas accès à cette ressource."
        ),
        new Delete(
            security: "is_granted('POST_DELETE', object)", // Seul un admin peut supprimer une tâche
            securityMessage: "Vous n'avez pas accès à cette ressource."
        ),
    ],
    normalizationContext: ['groups' => [Task::GROUP_READ]],
    denormalizationContext: ['groups' => [Task::GROUP_WRITE]]
)]
class Task
{
    public const GROUP_READ = 'task:read';
    public const GROUP_WRITE = 'task:write';
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Assert\NotBlank(message: "Le titre ne peut pas être vide.")]
    #[ORM\Column(length: 255, nullable: false)]
    #[Groups([self::GROUP_READ, self::GROUP_WRITE])]
    private ?string $title;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups([self::GROUP_READ, self::GROUP_WRITE])]
    private ?string $description = null;

    #[ORM\Column(type: 'string', enumType: TaskStatus::class)]
    #[Groups([self::GROUP_READ, self::GROUP_WRITE])]
    private ?TaskStatus $status = null;

    #[ORM\Column(type: 'string', enumType: TaskPriority::class)]
    #[Groups([self::GROUP_READ, self::GROUP_WRITE])]
    private ?TaskPriority $priority = null;

    #[ORM\ManyToOne(inversedBy: 'tasks')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups([self::GROUP_READ])]
    private ?User $user = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getStatus(): ?TaskStatus
    {
        return $this->status;
    }

    public function setStatus(TaskStatus $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getPriority(): ?TaskPriority
    {
        return $this->priority;
    }

    public function setPriority(TaskPriority $priority): static
    {
        $this->priority = $priority;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }
}
