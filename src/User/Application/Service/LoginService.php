<?php

namespace App\User\Application\Service;

use App\User\Application\Ports\LoginUseCase;
use App\User\Application\Ports\UserRepositoryInterface;
use App\User\Application\Dto\LoginCommand;
use App\User\Domain\Model\UserModel;
use App\User\Domain\Exceptions\InvalidCredentialsException;
use App\User\Domain\ValueObjects\UserPassword;

class LoginService implements LoginUseCase {
    private UserRepositoryInterface $repository;

    public function __construct(UserRepositoryInterface $repository) {
        $this->repository = $repository;
    }

    public function execute(LoginCommand $command): UserModel {
        // 1. Obtener al usuario desde la infraestructura a través del puerto
        $user = $this->repository->getByEmail($command->email);

        // 2. Si no existe, lanzamos la excepción de dominio
        if ($user === null) {
            throw InvalidCredentialsException::becauseCredentialsAreInvalid();
        }

        // 3. Reconstruir el Value Object de la contraseña a partir del hash guardado en BD
        $passwordVO = UserPassword::createFromHash($user->getPasswordHash());

        // 4. Delegamos la verificación de la contraseña al Value Object (Regla de la guía)
        $isValid = $passwordVO->verifyPlain($command->password);

        if (!$isValid) {
            throw InvalidCredentialsException::becauseCredentialsAreInvalid();
        }

        return $user;
    }
}