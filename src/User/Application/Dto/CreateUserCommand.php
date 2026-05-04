<?php

namespace App\User\Application\Dto;

class CreateUserCommand {
    public string $name;
    public string $email;
    public string $plainPassword;
    public string $role;

    public function __construct(string $name, string $email, string $plainPassword, string $role) {
        $this->name = $name;
        $this->email = $email;
        $this->plainPassword = $plainPassword;
        $this->role = $role;
    }
}