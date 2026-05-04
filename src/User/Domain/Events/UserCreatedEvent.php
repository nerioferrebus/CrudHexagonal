<?php

namespace App\User\Domain\Events;

class UserCreatedEvent {
    public readonly string $email;
    public readonly \DateTimeImmutable $occurredOn;

    public function __construct(string $email) {
        $this->email = $email;
        // Registramos la fecha y hora exacta en la que ocurrió el evento
        $this->occurredOn = new \DateTimeImmutable();
    }
}