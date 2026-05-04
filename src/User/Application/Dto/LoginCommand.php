<?php

namespace App\User\Application\Dto;

readonly class LoginCommand {
    public function __construct(
        public string $email,
        public string $password
    ) {}
}