<?php

namespace App\User\Application\Ports;

use App\User\Application\Dto\CreateUserCommand;

interface CreateUserUseCase {
    /**
     * Ejecuta el caso de uso para crear un usuario.
     * Recibe los datos primitivos a través del Command.
     */
    public function execute(CreateUserCommand $command): void;
}