<?php

namespace App\User\Application\Ports\Out;

use App\User\Domain\Model\UserModel;

interface UpdateUserPort {
    public function update(UserModel $user): UserModel;
}
