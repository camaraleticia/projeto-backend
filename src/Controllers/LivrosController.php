<?php
namespace Src\Controllers;

use Src\Core\Request;
use Src\Core\Response;
use Src\Repositories\LivroRepository;
use Src\Repositories\AutorRepository;
use Src\Services\LivroService;
use Src\Utils\Validator;

class LivrosController {
    private \PDO $db;
    private LivroRepository $repo;
    private AutorRepository $autorRepo;
    private LivroService $service;

    public function __construct(\PDO $db) {
        $this->db = $db;
        $this->repo = new LivroRepository($db);
        $this->autorRepo = new AutorRepository($db);
        $this->service = new LivroService($this->repo);
    }

    public function index(Request $request, Response $response) {
        $titulo = $request->query['titulo'] ?? null;
        $autor = $request->query['autor'] ?? null;
        $data = $this->repo->all($titulo, $autor);
        $response->json($data, 200);
    }

    public function show(Request $request, Response $response, array $params) {
        $id = (int)($params['id'] ?? 0);
        $livro = $this->repo->find($id);
        if (!$livro) return $response->json(['error' => 'Livro não encontrado'], 404);
        $response->json($livro, 200);
    }

    public function store(Request $request, Response $response) {
        if (!is_array($request->body)) return $response->json(['error'=>'Request must be JSON'], 400);
        $missing = Validator::requireFields($request->body, ['titulo','autor_id']);
        if ($missing) return $response->json(['error' => 'Campos obrigatórios faltando', 'fields' => $missing], 400);

        $autorId = (int)$request->body['autor_id'];
        $autor = $this->autorRepo->find($autorId);
        if (!$autor) return $response->json(['error' => 'Autor não encontrado'], 400);

        // ISBN unico
        $isbn = $request->body['isbn'] ?? null;
        if (!$this->service->isIsbnUnique($isbn)) {
            return $response->json(['error' => 'ISBN já existe no sistema'], 400);
        }

        $year = isset($request->body['ano_publicacao']) ? (int)$request->body['ano_publicacao'] : null;
        if ($year !== null && !Validator::isValidYear($year)) {
            return $response->json(['error' => 'Ano de publicação inválido'], 400);
        }

        $data = [
            'titulo' => trim($request->body['titulo']),
            'genero' => $request->body['genero'] ?? null,
            'ano_publicacao' => $year,
            'isbn' => $isbn ?? null,
            'autor_id' => $autorId
        ];

        $id = $this->repo->create($data);
        $livro = $this->repo->find($id);
        return $response->json($livro, 201);
    }

    public function update(Request $request, Response $response, array $params) {
        $id = (int)($params['id'] ?? 0);
        if (!is_array($request->body)) return $response->json(['error'=>'Request must be JSON'], 400);
        $missing = Validator::requireFields($request->body, ['titulo','autor_id']);
        if ($missing) return $response->json(['error' => 'Campos obrigatórios faltando', 'fields' => $missing], 400);

        $livro = $this->repo->find($id);
        if (!$livro) return $response->json(['error' => 'Livro não encontrado'], 404);

        $autorId = (int)$request->body['autor_id'];
        $autor = $this->autorRepo->find($autorId);
        if (!$autor) return $response->json(['error' => 'Autor não encontrado'], 400);

        $isbn = $request->body['isbn'] ?? null;
        if (!$this->service->isIsbnUnique($isbn, $id)) {
            return $response->json(['error' => 'ISBN já existe no sistema'], 400);
        }

        $year = isset($request->body['ano_publicacao']) ? (int)$request->body['ano_publicacao'] : null;
        if ($year !== null && !Validator::isValidYear($year)) {
            return $response->json(['error' => 'Ano de publicação inválido'], 400);
        }

        $data = [
            'titulo' => trim($request->body['titulo']),
            'genero' => $request->body['genero'] ?? null,
            'ano_publicacao' => $year,
            'isbn' => $isbn ?? null,
            'autor_id' => $autorId
        ];

        $this->repo->update($id, $data);
        $livro = $this->repo->find($id);
        return $response->json($livro, 200);
    }

    public function patch(Request $request, Response $response, array $params) {
        $id = (int)($params['id'] ?? 0);
        if (!is_array($request->body)) return $response->json(['error'=>'Request must be JSON'], 400);
        $livro = $this->repo->find($id);
        if (!$livro) return $response->json(['error' => 'Livro não encontrado'], 404);

        if (isset($request->body['autor_id'])) {
            $autorId = (int)$request->body['autor_id'];
            $autor = $this->autorRepo->find($autorId);
            if (!$autor) return $response->json(['error' => 'Autor não encontrado'], 400);
        }

        if (array_key_exists('isbn', $request->body)) {
            $isbn = $request->body['isbn'];
            if (!$this->service->isIsbnUnique($isbn, $id)) {
                return $response->json(['error' => 'ISBN já existe no sistema'], 400);
            }
        }

        if (array_key_exists('ano_publicacao', $request->body)) {
            $year = $request->body['ano_publicacao'] !== null ? (int)$request->body['ano_publicacao'] : null;
            if ($year !== null && !Validator::isValidYear($year)) {
                return $response->json(['error' => 'Ano de publicação inválido'], 400);
            }
        }

        $ok = $this->repo->patch($id, $request->body);
        if (!$ok) return $response->json(['error' => 'Nada para atualizar'], 400);
        $livro = $this->repo->find($id);
        return $response->json($livro, 200);
    }

    public function delete(Request $request, Response $response, array $params) {
        $id = (int)($params['id'] ?? 0);
        $livro = $this->repo->find($id);
        if (!$livro) return $response->json(['error' => 'Livro não encontrado'], 404);
        $this->repo->delete($id);
        return $response->json(['message' => 'Livro excluído com sucesso'], 200);
    }
}