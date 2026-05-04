<?php

namespace App\User\Application\Ports;

use App\User\Domain\Model\UserModel;

interface UserRepositoryInterface {
    public function getByEmail(string $email): ?UserModel;
    public function getById(int $id): ?UserModel;
    public function save(UserModel $user): UserModel;
    public function update(UserModel $user): UserModel;
    public function delete(int $id): void;
    public function getAll(): array;
}