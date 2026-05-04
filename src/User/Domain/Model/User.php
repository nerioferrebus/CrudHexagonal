<?php

namespace App\User\Domain\Model;

class User {
    private ?int $id;
    private string $name;
    private string $email;
    private string $passwordHash;

    public function __construct(?int $id, string $name, string $email, string $passwordHash) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->passwordHash = $passwordHash;
    }

    public function getId(): ?int { 
        return $this->id; 
    }

    public function getName(): string { 
        return $this->name; 
    }

    public function getEmail(): string { 
        return $this->email; 
    }

    // Regla de seguridad vital de la guía: El dominio sabe cómo verificar la contraseña
    public function verifyPassword(string $plainPassword): bool {
        return password_verify($plainPassword, $this->passwordHash);
    }
}