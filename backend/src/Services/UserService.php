<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Firebase\JWT\JWT;
use Exception;

class UserService
{
    private UserRepository $userRepository;

    // Chave Secreta para assinar o token (Idealmente viria de variáveis de ambiente)
    private const JWT_SECRET = 'minha_chave_super_secreta_e_segura_123';

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function registerUser(array $data): User
    {
        if (empty($data['first_name']) || empty($data['last_name']) || empty($data['email']) || empty($data['password'])) {
            throw new Exception("Campos obrigatórios faltando: primeiro nome, último nome, email ou senha.");
        }

        if ($this->userRepository->findByEmail($data['email'])) {
            throw new Exception("Email já está em uso.");
        }

        if (strlen($data['password']) < 6) {
            throw new Exception("A nova senha deve ter pelo menos 6 caracteres.");
        }

        $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);

        $user = new User(
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $hashedPassword,
            $data['phone'] ?? null,
            null // image_profile será tratado separadamente
        );

        return $this->userRepository->create($user);
    }

    public function login(array $data): string
    {
        if (empty($data['email']) || empty($data['password'])) {
            throw new Exception("Email e senha são obrigatórios.");
        }

        $user = $this->userRepository->findByEmail($data['email']);

        if (!$user || !password_verify($data['password'], $user->password)) {
            throw new Exception("Credenciais inválidas.");
        }

        $issuedAt = time();
        $expirationTime = $issuedAt + 3600;

        $payload = [
            'iat' => $issuedAt,       // Issued At (Criado em)
            'exp' => $expirationTime, // Expiration (Expira em)
            'sub' => $user->id,       // Subject (Quem é o dono do token)
            'email' => $user->email   // Dados extras úteis
        ];

        // 5. Codificar e retornar o JWT
        return JWT::encode($payload, self::JWT_SECRET, 'HS256');
    }

    public function updateProfile(int $userId, array $data): User
    {
        $user = $this->userRepository->findById($userId);
        if (!$user) throw new Exception("Usuário não encontrado.");

        $user->firstName = $data['firstName'] ?? $user->firstName;
        $user->lastName = $data['lastName'] ?? $user->lastName;
        $user->phone = $data['phone'] ?? $user->phone;
        // Por enquanto tratamos imagem como string (url/path), upload de arquivo é outro passo
        $user->imageProfile = $data['imageProfile'] ?? $user->imageProfile;

        $this->userRepository->update($user);

        return $user;
    }

    public function updatePassword(int $userId, string $currentPassword, string $newPassword): bool
    {
        $user = $this->userRepository->findById($userId);
        if (!$user) throw new Exception("Usuário não encontrado.");

        if (!password_verify($currentPassword, $user->password)) {
            throw new Exception("Senha atual incorreta.");
        }

        if (strlen($newPassword) < 6) {
            throw new Exception("A nova senha deve ter pelo menos 6 caracteres.");
        }

        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        return $this->userRepository->updatePassword($userId, $newHash);
    }

    public function deleteUser(int $userId): bool
    {
        // O banco de dados já tem ON DELETE CASCADE configurado para as poesias
        return $this->userRepository->delete($userId);
    }

    public function getUserProfile(int $userId): User
    {
        $user = $this->userRepository->findById($userId);
        if (!$user) throw new Exception("Usuário não encontrado.");
        return $user;
    }
}
