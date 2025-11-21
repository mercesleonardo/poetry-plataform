<?php

namespace App\Controllers;

use App\Services\PoemService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Exception;

class PoemController
{
    private PoemService $poemService;

    public function __construct(PoemService $poemService)
    {
        $this->poemService = $poemService;
    }

    public function create(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();

        // RECUPERAR O ID DO USUÁRIO LOGADO (Graças ao Middleware)
        $userToken = $request->getAttribute('user');
        $userId = $userToken->sub; // 'sub' é o ID no padrão JWT

        try {
            $poem = $this->poemService->createPoem($data, $userId);

            $payload = json_encode([
                'error' => false,
                'message' => 'Poesia publicada com sucesso!',
                'data' => $poem
            ]);

            $response->getBody()->write($payload);
            return $response->withHeader('Content-Type', 'application/json')->withStatus(201);
        } catch (Exception $e) {
            $payload = json_encode(['error' => true, 'message' => $e->getMessage()]);
            $response->getBody()->write($payload);
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }
    }

    public function update(Request $request, Response $response, array $args): Response
    {
        $id = (int) $args['id'];
        $data = $request->getParsedBody();
        $userId = $request->getAttribute('user')->sub;

        try {
            $this->poemService->updatePoem($id, $data, $userId);

            $payload = json_encode(['error' => false, 'message' => 'Poesia atualizada com sucesso!']);
            $response->getBody()->write($payload);
            return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
        } catch (Exception $e) {
            $payload = json_encode(['error' => true, 'message' => $e->getMessage()]);
            $response->getBody()->write($payload);
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }
    }

    public function delete(Request $request, Response $response, array $args): Response
    {
        $id = (int) $args['id'];
        $userId = $request->getAttribute('user')->sub;

        try {
            $this->poemService->deletePoem($id, $userId);

            $payload = json_encode(['error' => false, 'message' => 'Poesia excluída com sucesso!']);
            $response->getBody()->write($payload);
            return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
        } catch (Exception $e) {
            $payload = json_encode(['error' => true, 'message' => $e->getMessage()]);
            $response->getBody()->write($payload);
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }
    }

    public function index(Request $request, Response $response): Response
    {
        $poems = $this->poemService->getAllPoems();

        $payload = json_encode(['data' => $poems]);
        $response->getBody()->write($payload);

        return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
    }

    public function myPoems(Request $request, Response $response): Response
    {
        $userId = $request->getAttribute('user')->sub;
        $poems = $this->poemService->getUserPoems($userId);

        $payload = json_encode(['data' => $poems]);
        $response->getBody()->write($payload);
        return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
    }
}
