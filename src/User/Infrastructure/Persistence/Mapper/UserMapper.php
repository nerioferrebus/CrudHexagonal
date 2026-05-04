<?php

namespace App\User\Infrastructure\Persistence\Mapper;

use App\User\Domain\Model\UserModel;
use App\User\Domain\ValueObjects\UserEmail;
use App\User\Domain\ValueObjects\UserPassword;
use App\User\Domain\Enums\UserRole;
use App\User\Domain\Enums\UserStatusEnum;

class UserMapper {
    public static function toDomain(array $row): UserModel {
        // Usamos reflexión para saltarnos el constructor privado y no forzar el estado PENDING
        $reflection = new \ReflectionClass(UserModel::class);
        $user = $reflection->newInstanceWithoutConstructor();

        $setProp = function($prop, $val) use ($reflection, $user) {
            $p = $reflection->getProperty($prop);
            $p->setAccessible(true);
            $p->setValue($user, $val);
        };

        $setProp('id', (int)$row['id']);
        $setProp('name', $row['name']);
        $setProp('email', new UserEmail($row['email']));
        $setProp('password', UserPassword::createFromHash($row['password']));
        $setProp('role', UserRole::from($row['role']));
        $setProp('status', UserStatusEnum::from($row['status']));

        return $user;
    }
}