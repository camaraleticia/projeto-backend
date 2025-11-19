<?php
namespace Src\Controllers;

use Src\Core\Request;
use Src\Core\Response;

class HomeController {
    private \PDO $db;
    public function __construct(\PDO $db) { $this->db = $db; }

    public function index(Request $request, Response $response, array $params = []) {
        $rotas = [
            ['method'=>'GET','path'=>'/','desc'=>'Apresentação da API'],
            ['method'=>'GET','path'=>'/api/autores','desc'=>'Lista autores (opcional ?nome=)'],
            ['method'=>'GET','path'=>'/api/autores/{id}','desc'=>'Detalhes do autor'],
            ['method'=>'POST','path'=>'/api/autores','desc'=>'Criar autor'],
            ['method'=>'PUT','path'=>'/api/autores/{id}','desc'=>'Atualizar autor (substituir)'],
            ['method'=>'PATCH','path'=>'/api/autores/{id}','desc'=>'Atualizar autor (parcial)'],
            ['method'=>'DELETE','path'=>'/api/autores/{id}','desc'=>'Excluir autor (se não tiver livros)'],
            ['method'=>'GET','path'=>'/api/livros','desc'=>'Lista livros (opcional ?titulo=&autor=)'],
            ['method'=>'GET','path'=>'/api/livros/{id}','desc'=>'Detalhes do livro'],
            ['method'=>'POST','path'=>'/api/livros','desc'=>'Criar livro'],
            ['method'=>'PUT','path'=>'/api/livros/{id}','desc'=>'Atualizar livro (substituir)'],
            ['method'=>'PATCH','path'=>'/api/livros/{id}','desc'=>'Atualizar livro (parcial)'],
            ['method'=>'DELETE','path'=>'/api/livros/{id}','desc'=>'Excluir livro'],
        ];

        $autores = ['Larissa Correa de Matos', 'Letícia Padilha Câmara'];
        $response->json(['autores' => $autores, 'rotas' => $rotas]);
    }
}