<?php

namespace App\User\Domain\ValueObjects;

use App\User\Domain\Exceptions\InvalidUserPasswordException;

class UserPassword {
    private string $hash;

    private function __construct(string $hash) {
        $this->hash = $hash;
    }

    // Aquí es donde aplicamos las validaciones (cuando el usuario escribe su clave)
    public static function createFromPlain(string $plainPassword): self {
        $min = 8; // Longitud mínima exigida por el negocio
        
        if (empty(trim($plainPassword))) {
            throw InvalidUserPasswordException::becauseValueIsEmpty();
        }

        if (strlen($plainPassword) < $min) {
            throw InvalidUserPasswordException::becauseLengthIsTooShort($min);
        }

        $hash = password_hash($plainPassword, PASSWORD_BCRYPT);
        return new self($hash);
    }

    // Cuando cargamos de la BD, no validamos longitud porque ya es un hash
    public static function createFromHash(string $hash): self {
        return new self($hash);
    }

    public function verifyPlain(string $plainPassword): bool {
        return password_verify($plainPassword, $this->hash);
    }

    public function getHash(): string {
        return $this->hash;
    }
}