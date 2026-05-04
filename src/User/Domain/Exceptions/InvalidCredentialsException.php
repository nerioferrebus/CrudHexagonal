<?php

namespace App\User\Domain\Exceptions;

use DomainException;

class InvalidCredentialsException extends DomainException {
    public static function becauseCredentialsAreInvalid(): self {
        return new self("El correo electrónico o la contraseña son incorrectos.");
    }

    public static function becauseUserIsNotActive(): self {
        return new self("Tu cuenta aún no ha sido activada por un administrador.");
    }
}