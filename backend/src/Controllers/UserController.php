<?php

namespace App\Controllers;

use Exception;
use App\Services\UserService;
use App\Services\ImageService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class UserController
{
    private UserService $userService;
    private ImageService $imageService;

    public function __construct(UserService $userService, ImageService $imageService)
    {
        $this->userService = $userService;
        $this->imageService = $imageService;
    }

    public function getProfile(Request $request, Response $response): Response
    {
        $userId = $request->getAttribute('user')->sub; // ID do token JWT

        try {
            $user = $this->userService->getUserProfile($userId);

            $userData = (array) $user;
            unset($userData['password']);

            $payload = json_encode(['data' => $userData]);
            $response->getBody()->write($payload);
            return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
        } catch (Exception $e) {
            $response->getBody()->write(json_encode(['error' => true, 'message' => $e->getMessage()]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }
    }

    public function updateProfile(Request $request, Response $response): Response
    {
        $userId = $request->getAttribute('user')->sub;
        $data = $request->getParsedBody();

        try {
            $updatedUser = $this->userService->updateProfile($userId, $data);

            $userData = (array) $updatedUser;
            unset($userData['password']);

            $payload = json_encode([
                'error' => false,
                'message' => 'Perfil atualizado com sucesso!',
                'data' => $userData
            ]);
            $response->getBody()->write($payload);
            return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
        } catch (Exception $e) {
            $response->getBody()->write(json_encode(['error' => true, 'message' => $e->getMessage()]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }
    }

    public function uploadImage(Request $request, Response $response): Response
    {
        $userId = $request->getAttribute('user')->sub;

        $uploadedFiles = $request->getUploadedFiles();

        if (empty($uploadedFiles['image'])) {
            $payload = json_encode(['error' => true, 'message' => 'Nenhuma imagem foi enviada.']);
            $response->getBody()->write($payload);
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }

        $file = $uploadedFiles['image'];

        try {
            $imagePath = $this->imageService->upload($file);

            $this->userService->updateProfile($userId, ['imageProfile' => $imagePath]);

            $payload = json_encode([
                'error' => false,
                'message' => 'Imagem de perfil atualizada com sucesso!',
                'image_url' => $imagePath
            ]);

            $response->getBody()->write($payload);
            return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
        } catch (Exception $e) {
            $payload = json_encode(['error' => true, 'message' => $e->getMessage()]);
            $response->getBody()->write($payload);
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }
    }

    public function changePassword(Request $request, Response $response): Response
    {
        $userId = $request->getAttribute('user')->sub;
        $data = $request->getParsedBody();

        if (empty($data['current_password']) || empty($data['new_password'])) {
            $payload = json_encode(['error' => true, 'message' => 'Informe a senha atual e a nova senha.']);
            $response->getBody()->write($payload);
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }

        try {
            $this->userService->updatePassword($userId, $data['current_password'], $data['new_password']);

            $payload = json_encode(['error' => false, 'message' => 'Senha alterada com sucesso!']);
            $response->getBody()->write($payload);
            return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
        } catch (Exception $e) {
            $response->getBody()->write(json_encode(['error' => true, 'message' => $e->getMessage()]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }
    }

    public function deleteAccount(Request $request, Response $response): Response
    {
        $userId = $request->getAttribute('user')->sub;

        try {
            $this->userService->deleteUser($userId);

            $payload = json_encode(['error' => false, 'message' => 'Conta e poesias excluídas com sucesso.']);
            $response->getBody()->write($payload);
            return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
        } catch (Exception $e) {
            $response->getBody()->write(json_encode(['error' => true, 'message' => $e->getMessage()]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }
    }
}
