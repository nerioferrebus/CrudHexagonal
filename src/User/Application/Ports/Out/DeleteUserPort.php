<?php

namespace App\User\Application\Ports\Out;

interface DeleteUserPort {
    public function delete(int $userId): void;
}
