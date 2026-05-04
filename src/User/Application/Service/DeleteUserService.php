<?php

namespace App\User\Application\Service;

use App\User\Application\Ports\UserRepositoryInterface;
use App\User\Application\Dto\DeleteUserCommand;
use App\User\Domain\Exceptions\UserNotFoundException;

class DeleteUserService {
    private UserRepositoryInterface $repository;

    public function __construct(UserRepositoryInterface $repository) {
        $this->repository = $repository;
    }

    public function execute(DeleteUserCommand $command): void {
        // 1. Verificación obligatoria de la guía: El usuario debe existir antes de borrarlo
        $existingUser = $this->repository->getById($command->getId());
        
        if ($existingUser === null) {
            throw UserNotFoundException::becauseIdDoesNotExist($command->getId());
        }

        // 2. Si existe, procedemos a borrarlo
        $this->repository->delete($command->getId());
    }
}