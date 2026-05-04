<?php

namespace App\User\Application\Ports;

use App\User\Application\Dto\LoginCommand;
use App\User\Domain\Model\UserModel;

interface LoginUseCase {
    /**
     * @param LoginCommand $command
     * @return UserModel
     * @throws \App\User\Domain\Exceptions\InvalidCredentialsException
     */
    public function execute(LoginCommand $command): UserModel;
}