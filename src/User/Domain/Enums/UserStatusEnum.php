<?php

namespace App\User\Domain\Enums;

use InvalidArgumentException; 

enum UserStatusEnum: string {
    case PENDING = 'pending';
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';

    // 1. Retorna todos los valores válidos en un arreglo simple
    public static function values(): array {
        return array_column(self::cases(), 'value');
    }

    // 2. Verifica si un string existe dentro de los valores válidos
    public static function isValid(string $value): bool {
        return in_array($value, self::values(), true);
    }

    // 3. Aplica la regla estricta: Si no es válido, revienta la aplicación inmediatamente
    public static function ensureIsValid(string $value): void {
        if (!self::isValid($value)) {
            // Nota: En un entorno 100% estricto, aquí lanzarías un InvalidUserStatusException
            throw new InvalidArgumentException("El estado '{$value}' no es un estado de usuario válido.");
        }
    }
}