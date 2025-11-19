<?php
namespace Src\Controllers;

use Src\Core\Request;
use Src\Core\Response;
use Src\Repositories\AutorRepository;
use Src\Repositories\LivroRepository;
use Src\Services\AutorService;
use Src\Utils\Validator;

class AutoresController {
    private \PDO $db;
    private AutorRepository $repo;
    private LivroRepository $livroRepo;
    private AutorService $service;

    public function __construct(\PDO $db) {
        $this->db = $db;
        $this->repo = new AutorRepository($db);
        $this->livroRepo = new LivroRepository($db);
        $this->service = new AutorService($this->repo, $this->livroRepo);
    }

    public function index(Request $request, Response $response) {
        $nome = $request->query['nome'] ?? null;
        $data = $this->repo->all($nome);
        $response->json($data, 200);
    }

    public function show(Request $request, Response $response, array $params) {
        $id = (int)($params['id'] ?? 0);
        $autor = $this->repo->find($id);
        if (!$autor) return $response->json(['error' => 'Autor não encontrado'], 404);
        $response->json($autor, 200);
    }

    public function store(Request $request, Response $response) {
        if (!is_array($request->body)) return $response->json(['error'=>'Request must be JSON'], 400);
        $missing = Validator::requireFields($request->body, ['nome']);
        if ($missing) return $response->json(['error' => 'Campos obrigatórios faltando', 'fields' => $missing], 400);

        $data = [
            'nome' => trim($request->body['nome']),
            'nacionalidade' => $request->body['nacionalidade'] ?? null,
            'data_nascimento' => $request->body['data_nascimento'] ?? null
        ];

        $id = $this->repo->create($data);
        $autor = $this->repo->find($id);
        return $response->json($autor, 201);
    }

    public function update(Request $request, Response $response, array $params) {
        $id = (int)($params['id'] ?? 0);
        if (!is_array($request->body)) return $response->json(['error'=>'Request must be JSON'], 400);
        $missing = Validator::requireFields($request->body, ['nome']);
        if ($missing) return $response->json(['error' => 'Campos obrigatórios faltando', 'fields' => $missing], 400);
        $autor = $this->repo->find($id);
        if (!$autor) return $response->json(['error' => 'Autor não encontrado'], 404);

        $data = [
            'nome' => trim($request->body['nome']),
            'nacionalidade' => $request->body['nacionalidade'] ?? null,
            'data_nascimento' => $request->body['data_nascimento'] ?? null
        ];

        $this->repo->update($id, $data);
        $autor = $this->repo->find($id);
        return $response->json($autor, 200);
    }

    public function patch(Request $request, Response $response, array $params) {
        $id = (int)($params['id'] ?? 0);
        if (!is_array($request->body)) return $response->json(['error'=>'Request must be JSON'], 400);
        $autor = $this->repo->find($id);
        if (!$autor) return $response->json(['error' => 'Autor não encontrado'], 404);

        $ok = $this->repo->patch($id, $request->body);
        if (!$ok) return $response->json(['error' => 'Nada para atualizar'], 400);
        $autor = $this->repo->find($id);
        return $response->json($autor, 200);
    }

    public function delete(Request $request, Response $response, array $params) {
        $id = (int)($params['id'] ?? 0);
        $autor = $this->repo->find($id);
        if (!$autor) return $response->json(['error' => 'Autor não encontrado'], 404);
        if (!$this->service->canDelete($id)) {
            return $response->json(['error' => 'Não é possível excluir autor que possua livros'], 400);
        }
        $this->repo->delete($id);
        return $response->json(['message' => 'Autor excluído com sucesso'], 200);
    }
}