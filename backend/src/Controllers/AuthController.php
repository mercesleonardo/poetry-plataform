<?php

namespace App\Controllers;

use App\Services\UserService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Exception;

class AuthController
{
    private UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function register(Request $request, Response $response): Response
    {
        $data = (array) $request->getParsedBody();

        try {
            $user = $this->userService->registerUser($data);

            $payload = json_encode([
                'error' => false,
                'message' => 'Usuário cadastrado com sucesso!',
                'data' => [
                    'id' => $user->id,
                    'email' => $user->email
                ]
            ]);

            $response->getBody()->write($payload);
            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(201);
        } catch (Exception $e) {
            $payload = json_encode([
                'error' => true,
                'message' => $e->getMessage()
            ]);

            $response->getBody()->write($payload);
            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(400);
        }
    }

    public function login(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();

        try {
            $token = $this->userService->login($data);

            $payload = json_encode([
                'error' => false,
                'message' => 'Login realizado com sucesso!',
                'token' => $token
            ]);

            $response->getBody()->write($payload);
            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(200);

        } catch (Exception $e) {
            $payload = json_encode([
                'error' => true,
                'message' => $e->getMessage()
            ]);

            $response->getBody()->write($payload);
            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(401);
        }
    }
}
