<?php

namespace App\User\Domain\Enums;

use InvalidArgumentException;

enum UserRole: string {
    case ADMIN = 'admin';
    case REGULAR = 'regular';

    public static function values(): array {
        return array_column(self::cases(), 'value');
    }

    public static function isValid(string $value): bool {
        return in_array($value, self::values(), true);
    }

    public static function ensureIsValid(string $value): void {
        if (!self::isValid($value)) {
            // Nota: En un entorno 100% estricto, aquí lanzarías un InvalidUserRoleException
            throw new InvalidArgumentException("El rol '{$value}' no es un rol de usuario válido.");
        }
    }
}