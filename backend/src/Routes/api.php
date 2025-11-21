<?php

use Slim\App;
use App\Middleware\AuthMiddleware;
use App\Controllers\AuthController;
use App\Controllers\PoemController;
use App\Controllers\UserController;
use Slim\Routing\RouteCollectorProxy;

return function (App $app) {

    // Rota de teste simples
    $app->get('/', function ($request, $response) {
        $payload = json_encode(['status' => 'API Online', 'version' => '1.0']);
        $response->getBody()->write($payload);
        return $response->withHeader('Content-Type', 'application/json');
    });

    $app->get('/poems', [PoemController::class, 'index']);

    // Grupo de Rotas de Autenticação
    $app->group('/auth', function (RouteCollectorProxy $group) {
        $group->post('/register', [AuthController::class, 'register']);
        $group->post('/login', [AuthController::class, 'login']);
    });

    // Tudo dentro deste grupo exige Token válido
    $app->group('/protected', function (RouteCollectorProxy $group) {
        $group->post('/poems', [PoemController::class, 'create']);
        $group->get('/poems/my', [PoemController::class, 'myPoems']); // Dashboard
        $group->put('/poems/{id}', [PoemController::class, 'update']); // Editar
        $group->delete('/poems/{id}', [PoemController::class, 'delete']); // Deletar

        $group->group('/user', function (RouteCollectorProxy $userGroup) {
            $userGroup->get('/profile', [UserController::class, 'getProfile']); // Ver dados
            $userGroup->put('/profile', [UserController::class, 'updateProfile']); // Atualizar dados
            $userGroup->post('/profile/image', [UserController::class, 'uploadImage']); // Upload imagem
            $userGroup->patch('/profile/password', [UserController::class, 'changePassword']); // Trocar senha
            $userGroup->delete('/profile', [UserController::class, 'deleteAccount']); // Excluir conta
        });

    })->add(new AuthMiddleware());
};
