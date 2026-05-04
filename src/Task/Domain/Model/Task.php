<?php

namespace App\Task\Domain\Model;

class Task {
    private ?int $id;
    private string $title;
    private string $description;
    private bool $completed;

    public function __construct(?int $id, string $title, string $description, bool $completed = false) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->completed = $completed;
    }

    public function getId(): ?int { 
        return $this->id; 
    }

    public function getTitle(): string { 
        return $this->title; 
    }

    public function getDescription(): string { 
        return $this->description; 
    }

    public function isCompleted(): bool { 
        return $this->completed; 
    }

    public function markAsCompleted(): void {
        $this->completed = true;
    }
}