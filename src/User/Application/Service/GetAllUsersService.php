<?php

namespace App\User\Application\Service;

use App\User\Application\Ports\GetAllUsersUseCase;
use App\User\Application\Ports\UserRepositoryInterface;
use App\User\Application\Dto\GetAllUsersQuery;

class GetAllUsersService implements GetAllUsersUseCase {
    private UserRepositoryInterface $repository;

    public function __construct(UserRepositoryInterface $repository) {
        $this->repository = $repository;
    }

    public function execute(GetAllUsersQuery $query): array {
        // Simplemente solicitamos al puerto de infraestructura que nos devuelva 
        // todos los modelos de dominio.
        return $this->repository->getAll();
    }
}
