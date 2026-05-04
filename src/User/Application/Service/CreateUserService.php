<?php

namespace App\User\Application\Service;

use App\User\Application\Ports\CreateUserUseCase;
use App\User\Application\Ports\UserRepositoryInterface;
use App\User\Application\Dto\CreateUserCommand;
use App\User\Application\Mapper\UserMapper;
use App\User\Domain\Exceptions\UserAlreadyExistsException;

class CreateUserService implements CreateUserUseCase {
    private UserRepositoryInterface $repository;

    // Inyectamos el puerto de salida (La interfaz, no la base de datos real)
    public function __construct(UserRepositoryInterface $repository) {
        $this->repository = $repository;
    }

    public function execute(CreateUserCommand $command): void {
        // 1. Regla de negocio: Validar que el correo no exista previamente
        $existingUser = $this->repository->getByEmail($command->email);
        
        if ($existingUser !== null) {
            // Lanzamos la excepción de dominio que creamos en el Paso 1
            throw new UserAlreadyExistsException($command->email);
        }

        // 2. Mapear el Command (datos primitivos) al UserModel (Value Objects)
        $userModel = UserMapper::fromCommandToModel($command);

        // 3. Persistir usando el puerto de salida
        $this->repository->save($userModel);
    }
}