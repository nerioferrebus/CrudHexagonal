<?php

namespace App\User\Application\Ports\Out;

use App\User\Domain\Model\UserModel;

interface GetUserByIdPort {
    public function getById(int $userId): ?UserModel;
}
