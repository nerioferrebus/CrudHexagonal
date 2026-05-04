<?php

namespace App\User\Application\Mapper;

use App\User\Application\Dto\CreateUserCommand;
use App\User\Domain\Model\UserModel;
use App\User\Domain\ValueObjects\UserEmail;
use App\User\Domain\ValueObjects\UserPassword;
use App\User\Domain\Enums\UserRole;

class UserMapper {
    public static function fromCommandToModel(CreateUserCommand $command): UserModel {
        // En lugar de "new UserModel", usamos el método de fábrica que asigna PENDING por defecto
        return UserModel::create(
            $command->name,
            new UserEmail($command->email),
            UserPassword::createFromPlain($command->plainPassword),
            UserRole::from($command->role)
        );
    }
}