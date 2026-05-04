<?php
declare(strict_types=1);

namespace App\Infrastructure\Adapters\Persistence\MySQL\Mapper;

use App\Infrastructure\Adapters\Persistence\MySQL\Dto\UserPersistenceDto;
use App\Infrastructure\Adapters\Persistence\MySQL\Entity\UserEntity;
use App\User\Domain\Model\UserModel;
use App\User\Domain\ValueObjects\UserEmail;
use App\User\Domain\ValueObjects\UserPassword;
use App\User\Domain\Enums\UserRole;
use App\User\Domain\Enums\UserStatusEnum;
use ReflectionClass;

final class UserPersistenceMapper
{
    public function fromModelToDto(UserModel $user): UserPersistenceDto
    {
        return new UserPersistenceDto(
            $user->getId(),
            $user->getName(),
            $user->getEmail(),
            $user->getPasswordHash(),
            $user->getRole(),
            $user->getStatus()
        );
    }

    public function fromDtoToEntity(UserPersistenceDto $dto): UserEntity
    {
        return new UserEntity(
            $dto->id(),
            $dto->name(),
            $dto->email(),
            $dto->password(),
            $dto->role(),
            $dto->status()
        );
    }

    public function fromRowToEntity(array $row): UserEntity
    {
        return new UserEntity(
            isset($row['id']) ? (int) $row['id'] : null,
            (string) $row['name'],
            (string) $row['email'],
            (string) $row['password'],
            (string) $row['role'],
            (string) $row['status'],
            isset($row['created_at']) ? (string) $row['created_at'] : null,
            isset($row['updated_at']) ? (string) $row['updated_at'] : null
        );
    }

    public function fromEntityToModel(UserEntity $entity): UserModel
    {
        $reflectionClass = new ReflectionClass(UserModel::class);
        $userModel = $reflectionClass->newInstanceWithoutConstructor();

        $reflectionPropertyId = $reflectionClass->getProperty('id');
        $reflectionPropertyId->setAccessible(true);
        $reflectionPropertyId->setValue($userModel, $entity->id());

        $reflectionPropertyName = $reflectionClass->getProperty('name');
        $reflectionPropertyName->setAccessible(true);
        $reflectionPropertyName->setValue($userModel, $entity->name());

        $reflectionPropertyEmail = $reflectionClass->getProperty('email');
        $reflectionPropertyEmail->setAccessible(true);
        $reflectionPropertyEmail->setValue($userModel, new UserEmail($entity->email()));

        $reflectionPropertyPassword = $reflectionClass->getProperty('password');
        $reflectionPropertyPassword->setAccessible(true);
        $reflectionPropertyPassword->setValue($userModel, UserPassword::createFromHash($entity->password()));

        $reflectionPropertyRole = $reflectionClass->getProperty('role');
        $reflectionPropertyRole->setAccessible(true);
        $reflectionPropertyRole->setValue($userModel, UserRole::from($entity->role()));

        $reflectionPropertyStatus = $reflectionClass->getProperty('status');
        $reflectionPropertyStatus->setAccessible(true);
        $reflectionPropertyStatus->setValue($userModel, UserStatusEnum::from($entity->status()));

        return $userModel;
    }

    public function fromRowToModel(array $row): UserModel
    {
        return $this->fromEntityToModel(
            $this->fromRowToEntity($row)
        );
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     * @return UserModel[]
     */
    public function fromRowsToModels(array $rows): array
    {
        $models = array();
        foreach ($rows as $row) {
            $models[] = $this->fromRowToModel($row);
        }
        return $models;
    }
}