<?php

namespace App\User\Domain\Events;

use App\User\Domain\Model\UserModel;

class UserUpdatedDomainEvent {
    private string $eventName;
    private UserModel $user;

    public function __construct(UserModel $user) {
        // Identificador único del evento
        $this->eventName = 'user.updated';
        $this->user = $user;
    }

    public function getEventName(): string {
        return $this->eventName;
    }

    // El payload exporta los datos críticos en un arreglo simple
    public function payload(): array {
        return [
            'id' => $this->user->getId(),
            'name' => $this->user->getName(),
            'email' => $this->user->getEmail(),
            'role' => $this->user->getRole(),
            'status' => $this->user->getStatus()
        ];
    }
}