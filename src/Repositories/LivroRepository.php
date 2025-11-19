<?php
namespace Src\Repositories;

class LivroRepository {
    private \PDO $db;
    public function __construct(\PDO $db) { $this->db = $db; }

    public function all(?string $titulo = null, ?string $autor = null): array {
        $sql = "SELECT l.*, a.nome as autor_nome FROM livros l JOIN autores a ON a.id = l.autor_id";
        $conds = [];
        $params = [];
        if ($titulo) { $conds[] = "l.titulo LIKE :titulo"; $params[':titulo'] = "%$titulo%"; }
        if ($autor) { $conds[] = "a.nome LIKE :autor"; $params[':autor'] = "%$autor%"; }
        if ($conds) $sql .= " WHERE " . implode(' AND ', $conds);
        $sql .= " ORDER BY l.id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array {
        $stmt = $this->db->prepare("SELECT l.*, a.nome as autor_nome FROM livros l JOIN autores a ON a.id = l.autor_id WHERE l.id = :id");
        $stmt->execute([':id' => $id]);
        $res = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $res ?: null;
    }

    public function create(array $data): int {
        $stmt = $this->db->prepare("INSERT INTO livros (titulo, genero, ano_publicacao, isbn, autor_id) VALUES (:titulo,:genero,:ano_publicacao,:isbn,:autor_id)");
        $stmt->execute([
            ':titulo' => $data['titulo'],
            ':genero' => $data['genero'] ?? null,
            ':ano_publicacao' => $data['ano_publicacao'] ?? null,
            ':isbn' => $data['isbn'] ?? null,
            ':autor_id' => $data['autor_id']
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("UPDATE livros SET titulo = :titulo, genero = :genero, ano_publicacao = :ano_publicacao, isbn = :isbn, autor_id = :autor_id WHERE id = :id");
        return $stmt->execute([
            ':titulo' => $data['titulo'],
            ':genero' => $data['genero'] ?? null,
            ':ano_publicacao' => $data['ano_publicacao'] ?? null,
            ':isbn' => $data['isbn'] ?? null,
            ':autor_id' => $data['autor_id'],
            ':id' => $id
        ]);
    }

    public function patch(int $id, array $data): bool {
        $fields = [];
        $params = [':id' => $id];
        if (isset($data['titulo'])) { $fields[] = 'titulo = :titulo'; $params[':titulo'] = $data['titulo']; }
        if (array_key_exists('genero', $data)) { $fields[] = 'genero = :genero'; $params[':genero'] = $data['genero']; }
        if (array_key_exists('ano_publicacao', $data)) { $fields[] = 'ano_publicacao = :ano_publicacao'; $params[':ano_publicacao'] = $data['ano_publicacao']; }
        if (array_key_exists('isbn', $data)) { $fields[] = 'isbn = :isbn'; $params[':isbn'] = $data['isbn']; }
        if (array_key_exists('autor_id', $data)) { $fields[] = 'autor_id = :autor_id'; $params[':autor_id'] = $data['autor_id']; }
        if (empty($fields)) return false;
        $sql = "UPDATE livros SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM livros WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function findByIsbn(?string $isbn): ?array {
        if (!$isbn) return null;
        $stmt = $this->db->prepare("SELECT * FROM livros WHERE isbn = :isbn");
        $stmt->execute([':isbn' => $isbn]);
        $res = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $res ?: null;
    }

    public function countByAutor(int $autorId): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) as c FROM livros WHERE autor_id = :id");
        $stmt->execute([':id' => $autorId]);
        return (int) $stmt->fetchColumn();
    }
}