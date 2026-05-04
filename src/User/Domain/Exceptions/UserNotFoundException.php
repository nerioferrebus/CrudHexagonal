<?php

namespace App\User\Domain\Exceptions;

use DomainException;

class UserNotFoundException extends DomainException {
    public static function becauseIdDoesNotExist(int $id): self {
        return new self("No se encontró ningún usuario con el ID: {$id}");
    }
}