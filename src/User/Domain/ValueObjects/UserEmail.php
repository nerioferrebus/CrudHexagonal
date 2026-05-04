<?php

namespace App\User\Domain\ValueObjects;

use App\User\Domain\Exceptions\InvalidUserEmailException;

class UserEmail {
    private string $value;

    public function __construct(string $value) {
        $value = trim($value);
        
        // Regla 1: No puede estar vacío
        if (empty($value)) {
            throw InvalidUserEmailException::becauseValueIsEmpty();
        }

        // Regla 2: Formato válido
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw InvalidUserEmailException::becauseFormatIsInvalid($value);
        }

        // Regla 3 del Checklist: Normalizar siempre a minúsculas
        $this->value = strtolower($value);
    }

    public function getValue(): string {
        return $this->value;
    }
}