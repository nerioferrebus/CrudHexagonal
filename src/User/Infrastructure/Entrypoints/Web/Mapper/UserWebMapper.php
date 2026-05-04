<?php

namespace App\User\Infrastructure\Entrypoints\Web\Mapper;

use App\User\Domain\Model\UserModel;
use App\User\Infrastructure\Entrypoints\Web\Dto\UserResponse;

class UserWebMapper {
    public static function fromModelToResponse(UserModel $user): UserResponse {
        return new UserResponse(
            $user->getId(),
            $user->getName(),
            $user->getEmail(),
            $user->getRole(),
            $user->getStatus()
        );
    }

    /**
     * @param UserModel[] $models
     * @return UserResponse[]
     */
    public static function fromModelsToResponses(array $models): array {
        return array_map(fn($model) => self::fromModelToResponse($model), $models);
    }
}
