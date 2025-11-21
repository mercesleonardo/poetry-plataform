<?php

namespace App\Repositories;

use PDO;
use App\Models\User;
use App\Config\Database;

class UserRepository
{
    private PDO $connection;

    public function __construct(Database $database)
    {
        $this->connection = $database->connect();
    }

    public function create(User $user): User
    {
        $sql = "INSERT INTO users (first_name, last_name, email, password, phone, image_profile)
                VALUES (:first_name, :last_name, :email, :password, :phone, :image_profile)";

        $stmt = $this->connection->prepare($sql);

        $stmt->execute([
            ':first_name' => $user->firstName,
            ':last_name' => $user->lastName,
            ':email' => $user->email,
            ':password' => $user->password,
            ':phone' => $user->phone,
            ':image_profile' => $user->imageProfile
        ]);

        $user->id = (int) $this->connection->lastInsertId();

        return $user;
    }

    public function update(User $user): bool
    {
        $sql = "UPDATE users SET
                first_name = :first_name,
                last_name = :last_name,
                phone = :phone,
                image_profile = :image_profile
                WHERE id = :id";

        $stmt = $this->connection->prepare($sql);
        return $stmt->execute([
            ':first_name' => $user->firstName,
            ':last_name' => $user->lastName,
            ':phone' => $user->phone,
            ':image_profile' => $user->imageProfile,
            ':id' => $user->id
        ]);
    }

    public function updatePassword(int $userId, string $newHash): bool
    {
        $sql = "UPDATE users SET password = :password WHERE id = :id";
        $stmt = $this->connection->prepare($sql);
        return $stmt->execute([
            ':password' => $newHash,
            ':id' => $userId
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM users WHERE id = :id";
        $stmt = $this->connection->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function findByEmail(string $email): ?User
    {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";

        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':email' => $email]);

        $data = $stmt->fetch();

        if (!$data) {
            return null;
        }

        $user = new User(
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $data['password'],
            $data['phone'],
            $data['image_profile']
        );
        $user->id = (int) $data['id'];

        return $user;
    }

    public function findById(int $id): ?User
    {
        $sql = "SELECT * FROM users WHERE id = :id LIMIT 1";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':id' => $id]);

        $data = $stmt->fetch();
        if (!$data) return null;

        $user = new User(
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $data['password'],
            $data['phone'],
            $data['image_profile']
        );
        $user->id = $data['id'];

        return $user;
    }
}
