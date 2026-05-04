<?php

namespace App\User\Domain\Exceptions;

use InvalidArgumentException;

class InvalidUserPasswordException extends InvalidArgumentException
{
    public static function becauseValueIsEmpty()
    {
        return new self('La contraseña no puede estar vacía.');
    }

    public static function becauseLengthIsTooShort($min)
    {
        return new self('La contraseña debe tener al menos ' . $min . ' caracteres.');
    }
}