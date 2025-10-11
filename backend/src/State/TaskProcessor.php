<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use Symfony\Bundle\SecurityBundle\Security;
use App\Entity\Task;

class TaskProcessor implements ProcessorInterface
{
    public function __construct(
        private ProcessorInterface $persistProcessor,
        private Security $security
    ) {}

    public function process($data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        if (!$data instanceof Task) {
            throw new \InvalidArgumentException('Le data doit être une instance de Task.');
        }

        $user = $this->security->getUser();

        if (!$user) {
            throw new \RuntimeException('Utilisateur non authentifié.');
        }

        $data->setUser($user);

        return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
    }
}
