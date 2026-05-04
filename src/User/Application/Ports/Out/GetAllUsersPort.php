<?php

namespace App\User\Application\Ports\Out;

use App\User\Domain\Model\UserModel;

interface GetAllUsersPort {
    /**
     * @return UserModel[]
     */
    public function getAll(): array;
}
