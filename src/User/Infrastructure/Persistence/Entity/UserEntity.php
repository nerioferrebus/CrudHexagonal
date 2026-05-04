<?php

namespace App\User\Infrastructure\Persistence\Entity;

/**
 * Representa la estructura física de la tabla 'users' en la DB.
 */
class UserEntity {
    public ?int $id;
    public string $name;
    public string $email;
    public string $password;
    public string $role;
    public string $status;

    public function __construct(?int $id, string $name, string $email, string $password, string $role, string $status) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
        $this->status = $status;
    }
}