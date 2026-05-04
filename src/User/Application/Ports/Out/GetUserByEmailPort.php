<?php

namespace App\User\Application\Ports\Out;

use App\User\Domain\Model\UserModel;

interface GetUserByEmailPort {
    public function getByEmail(string $email): ?UserModel;
}
