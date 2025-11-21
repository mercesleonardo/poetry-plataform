<?php

use DI\Container;
use Slim\Factory\AppFactory;
use App\Middleware\CorsMiddleware;

require __DIR__ . '/../vendor/autoload.php';

// 1. Container e App
$container = new Container();
AppFactory::setContainer($container);
$app = AppFactory::create();

// 2. Middlewares Globais
$app->addErrorMiddleware(true, true, true);
$app->addBodyParsingMiddleware(); // Processa JSON no body

// --- 2. TRATAMENTO DE PREFLIGHT (OPTIONS) ---
// Isso impede que o Slim dê erro 404/405 quando o navegador pergunta "posso mandar dados?"
$app->options('/{routes:.+}', function ($request, $response, $args) {
    return $response;
});

// --- 3. REGISTRAR O MIDDLEWARE DE CORS ---
// É importante adicionar este middleware ANTES das rotas serem processadas
$app->add(new CorsMiddleware());

// 4. Importar e Registrar Rotas
// Carrega a função retornada pelo arquivo api.php e executa passando o $app
$routes = require __DIR__ . '/../src/Routes/api.php';
$routes($app);

// 5. Executar
$app->run();