<?php

namespace App\User\Application\Service;

use App\User\Application\Ports\UserRepositoryInterface;
use App\User\Application\Dto\UpdateUserCommand;
use App\User\Domain\Exceptions\UserNotFoundException;
use App\User\Domain\Exceptions\UserAlreadyExistsException;
use App\User\Domain\Model\UserModel;
use App\User\Domain\ValueObjects\UserEmail;
use App\User\Domain\Enums\UserRole;
use App\User\Domain\Enums\UserStatusEnum;
use App\User\Domain\ValueObjects\UserPassword;

class UpdateUserService {
    private UserRepositoryInterface $repository;

    public function __construct(UserRepositoryInterface $repository) {
        $this->repository = $repository;
    }

    public function execute(UpdateUserCommand $command): void {
        // 1. Verificar que el usuario que intentamos actualizar realmente existe
        $existingUser = $this->repository->getById($command->getId());
        if ($existingUser === null) {
            throw UserNotFoundException::becauseIdDoesNotExist($command->getId());
        }

        // 2. Verificar que el NUEVO email no pertenezca a OTRO usuario
        $userWithNewEmail = $this->repository->getByEmail($command->getEmail());
        if ($userWithNewEmail !== null && $userWithNewEmail->getId() !== $command->getId()) {
            throw UserAlreadyExistsException::becauseEmailAlreadyExists($command->getEmail());
        }

        // 3. Reconstruir el modelo con los datos nuevos, pero manteniendo la contraseña y estado originales
        // Nota: Al ser estricto con DDD, usamos Reflection como en el repositorio, o creamos un método 
        // especial en el modelo. Para mantenerlo simple, usamos la reflexión aquí o asumimos que el 
        // repositorio se encargará de actualizar solo lo que le pasemos.
        // En una arquitectura 100% inmutable, el modelo debería tener un método update().
        
        // Creamos un clon exacto usando el estado actual y los datos del Command
        $reflection = new \ReflectionClass(UserModel::class);
        $updatedUser = $reflection->newInstanceWithoutConstructor();
        
        $setProp = function($obj, $prop, $val) use ($reflection) {
            $p = $reflection->getProperty($prop);
            $p->setAccessible(true);
            $p->setValue($obj, $val);
        };

        $setProp($updatedUser, 'id', $command->getId());
        $setProp($updatedUser, 'name', $command->getName());
        $setProp($updatedUser, 'email', new UserEmail($command->getEmail()));
        $setProp($updatedUser, 'password', UserPassword::createFromHash($existingUser->getPasswordHash())); // Mantiene la anterior
        $setProp($updatedUser, 'role', UserRole::from($command->getRole()));
        $setProp($updatedUser, 'status', UserStatusEnum::from($existingUser->getStatus())); // Mantiene el anterior

        // 4. Guardar
        $this->repository->save($updatedUser);
    }
}