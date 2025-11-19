<?php
declare(strict_types=1);

require __DIR__ . '/src/Config/Database.php';
require __DIR__ . '/src/Core/Request.php';
require __DIR__ . '/src/Core/Response.php';
require __DIR__ . '/src/Core/Router.php';
require __DIR__ . '/src/Utils/Validator.php';


require __DIR__ . '/src/Repositories/AutorRepository.php';
require __DIR__ . '/src/Repositories/LivroRepository.php';
require __DIR__ . '/src/Services/AutorService.php';
require __DIR__ . '/src/Services/LivroService.php';

require __DIR__ . '/src/Controllers/HomeController.php';
require __DIR__ . '/src/Controllers/AutoresController.php';
require __DIR__ . '/src/Controllers/LivrosController.php';



use Src\Config\Database;
use Src\Core\Request;
use Src\Core\Response;
use Src\Core\Router;
use Src\Controllers\HomeController;
use Src\Controllers\AutoresController;
use Src\Controllers\LivrosController;

// inicia DB (singleton)
$db = Database::getInstance()->getConnection();

// cria Request e Router
$request = new Request();
$response = new Response();

// instância dos controllers (injeção simples)
$homeController = new HomeController($db);
$autoresController = new AutoresController($db);
$livrosController = new LivrosController($db);

// rotas - método, path, handler (controller, method)
$router = new Router($request, $response);

// rota raiz
$router->get('/', [$homeController, 'index']);

// ROTAS AUTORES
$router->get('/api/autores', [$autoresController, 'index']);
$router->get('/api/autores/{id}', [$autoresController, 'show']);
$router->post('/api/autores', [$autoresController, 'store']);
$router->put('/api/autores/{id}', [$autoresController, 'update']);
$router->patch('/api/autores/{id}', [$autoresController, 'patch']);
$router->delete('/api/autores/{id}', [$autoresController, 'delete']);

// ROTAS LIVROS
$router->get('/api/livros', [$livrosController, 'index']);
$router->get('/api/livros/{id}', [$livrosController, 'show']);
$router->post('/api/livros', [$livrosController, 'store']);
$router->put('/api/livros/{id}', [$livrosController, 'update']);
$router->patch('/api/livros/{id}', [$livrosController, 'patch']);
$router->delete('/api/livros/{id}', [$livrosController, 'delete']);

// executa roteamento
$router->run();