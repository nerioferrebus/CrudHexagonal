<?php

namespace App\User\Application\Ports;

use App\User\Application\Dto\GetAllUsersQuery;
use App\User\Domain\Model\UserModel;

interface GetAllUsersUseCase {
    /**
     * @param GetAllUsersQuery $query
     * @return UserModel[]
     */
    public function execute(GetAllUsersQuery $query): array;
}
