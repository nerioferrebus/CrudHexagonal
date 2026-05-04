<?php

namespace App\User\Domain\Model;

use App\User\Domain\ValueObjects\UserEmail;
use App\User\Domain\ValueObjects\UserPassword;
use App\User\Domain\Enums\UserRole;
use App\User\Domain\Enums\UserStatusEnum;

class UserModel {
    private ?int $id;
    private string $name;
    private UserEmail $email;
    private UserPassword $password;
    private UserRole $role;
    private UserStatusEnum $status;

    // 1. El constructor ahora es PRIVADO. 
    // Nadie puede hacer "new UserModel()" libremente desde afuera.
    private function __construct(
        ?int $id, 
        string $name, 
        UserEmail $email, 
        UserPassword $password, 
        UserRole $role, 
        UserStatusEnum $status
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
        $this->status = $status;
    }

    // 2. Regla del Checklist: create() siempre asigna PENDING
    public static function create(string $name, UserEmail $email, UserPassword $password, UserRole $role): self {
        return new self(
            null, // Aún no tiene ID en la base de datos
            $name,
            $email,
            $password,
            $role,
            UserStatusEnum::PENDING // Asignación obligatoria e inmutable al nacer
        );
    }

    // 3. Regla del Checklist: activate() retorna un nuevo objeto (Inmutabilidad)
    public function activate(): self {
        return new self(
            $this->id,
            $this->name,
            $this->email,
            $this->password,
            $this->role,
            UserStatusEnum::ACTIVE
        );
    }

    // 4. Regla del Checklist: deactivate() retorna un nuevo objeto (Inmutabilidad)
    public function deactivate(): self {
        return new self(
            $this->id,
            $this->name,
            $this->email,
            $this->password,
            $this->role,
            UserStatusEnum::INACTIVE
        );
    }

    // Getters para extraer los valores primitivos
    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getEmail(): string { return $this->email->getValue(); }
    public function getPasswordHash(): string { return $this->password->getHash(); }
    public function getRole(): string { return $this->role->value; }
    public function getStatus(): string { return $this->status->value; }
}