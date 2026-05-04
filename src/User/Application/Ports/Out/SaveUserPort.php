<?php

namespace App\User\Application\Ports\Out;

use App\User\Domain\Model\UserModel;

interface SaveUserPort {
    public function save(UserModel $user): UserModel;
}