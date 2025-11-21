<?php

namespace App\Models;

class Poem
{
    public ?int $id = null;
    public int $userId;
    public string $title;
    public string $description;
    public ?string $createdAt = null;

    // O autor (objeto User) pode ser carregado depois para exibição
    public ?string $authorName = null;

    public function __construct(int $userId, string $title, string $description)
    {
        $this->userId = $userId;
        $this->title = $title;
        $this->description = $description;
    }
}
