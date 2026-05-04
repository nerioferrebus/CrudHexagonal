<?php

namespace App\User\Domain\Exceptions;

use DomainException;

class UserAlreadyExistsException extends DomainException
{
    public static function becauseEmailAlreadyExists($email)
    {
        return new self('Ya existe un usuario con el email: ' . $email);
    }
}