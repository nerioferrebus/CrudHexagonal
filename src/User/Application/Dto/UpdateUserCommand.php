<?php

namespace App\User\Application\Dto;

class UpdateUserCommand {
    private int $id;
    private string $name;
    private string $email;
    private string $role;

    public function __construct(int $id, string $name, string $email, string $role) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->role = $role;
    }

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getEmail(): string { return $this->email; }
    public function getRole(): string { return $this->role; }
}