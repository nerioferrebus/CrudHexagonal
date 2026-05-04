<?php

namespace App\User\Infrastructure\Entrypoints\Web\Dto;

readonly class UserResponse {
    public function __construct(
        public ?int $id,
        public string $name,
        public string $email,
        public string $role,
        public string $status
    ) {}
}
