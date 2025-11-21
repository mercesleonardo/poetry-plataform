<?php

namespace App\Repositories;

use PDO;
use App\Models\Poem;
use App\Config\Database;

class PoemRepository
{
    private PDO $connection;

    public function __construct(Database $database)
    {
        $this->connection = $database->connect();
    }

    public function create(Poem $poem): Poem
    {
        $sql = "INSERT INTO poems (user_id, title, description) VALUES (:user_id, :title, :description)";

        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            ':user_id' => $poem->userId,
            ':title' => $poem->title,
            ':description' => $poem->description
        ]);

        $poem->id = (int) $this->connection->lastInsertId();
        return $poem;
    }

    public function update(Poem $poem): bool
    {
        $sql = "UPDATE poems SET title = :title, description = :description WHERE id = :id";

        $stmt = $this->connection->prepare($sql);
        return $stmt->execute([
            ':title' => $poem->title,
            ':description' => $poem->description,
            ':id' => $poem->id
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM poems WHERE id = :id";
        $stmt = $this->connection->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function findAll(): array
    {
        $sql = "SELECT p.*, u.first_name, u.last_name, u.image_profile
                FROM poems p
                JOIN users u ON p.user_id = u.id
                ORDER BY p.created_at DESC";

        $stmt = $this->connection->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllByUserId(int $userId): array
    {
        $sql = "SELECT * from poems WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?Poem
    {
        $sql = "SELECT * FROM poems WHERE id = :id LIMIT 1";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':id' => $id]);

        $data = $stmt->fetch();

        if (!$data) return null;

        $poem = new Poem($data['user_id'], $data['title'], $data['description']);
        $poem->id = $data['id'];
        return $poem;
    }
}
