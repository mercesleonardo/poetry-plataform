<?php

namespace App\Middleware;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;

class CorsMiddleware
{
    public function __invoke(Request $request, RequestHandler $handler): Response
    {
        // Processa a requisição e pega a resposta
        $response = $handler->handle($request);

        // Adiciona os cabeçalhos que permitem o acesso
        return $response
            ->withHeader('Access-Control-Allow-Origin', '*') // Permite qualquer origem (em produção, troque '*' por 'http://localhost:5173')
            ->withHeader('Access-Control-Allow-Headers', 'X-Requested-With, Content-Type, Accept, Origin, Authorization') // Permite esses cabeçalhos (incluindo o Token)
            ->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, PATCH, OPTIONS'); // Permite esses métodos HTTP
    }
}
