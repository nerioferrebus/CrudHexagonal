<?php

namespace App\User\Infrastructure\Persistence\Mapper;

use App\User\Infrastructure\Persistence\Entity\UserEntity;
use App\User\Domain\Model\UserModel;
use App\User\Domain\ValueObjects\UserEmail;
use App\User\Domain\ValueObjects\UserPassword;
use App\User\Domain\Enums\UserRole;
use App\User\Domain\Enums\UserStatusEnum;

class UserInfrastructureMapper {
    /**
     * Convierte los datos de la base de datos al Modelo de Dominio.
     */
    public static function toDomain(UserEntity $entity): UserModel {
        // Usamos reflexión para reconstruir el objeto sin pasar por las validaciones de creación inicial
        $reflection = new \ReflectionClass(UserModel::class);
        $user = $reflection->newInstanceWithoutConstructor();

        $set = function($prop, $val) use ($reflection, $user) {
            $p = $reflection->getProperty($prop);
            $p->setAccessible(true);
            $p->setValue($user, $val);
        };

        $set('id', $entity->id);
        $set('name', $entity->name);
        $set('email', new UserEmail($entity->email));
        $set('password', UserPassword::createFromHash($entity->password));
        $set('role', UserRole::from($entity->role));
        $set('status', UserStatusEnum::from($entity->status));

        return $user;
    }

    /**
     * Convierte el Modelo de Dominio a una Entidad lista para SQL.
     */
    public static function toEntity(UserModel $model): UserEntity {
        return new UserEntity(
            $model->getId(),
            $model->getName(),
            $model->getEmail(),
            $model->getPasswordHash(),
            $model->getRole(),
            $model->getStatus()
        );
    }
}