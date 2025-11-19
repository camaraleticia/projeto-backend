<?php
namespace Src\Repositories;

class AutorRepository {
    private \PDO $db;
    public function __construct(\PDO $db) { $this->db = $db; }

    public function all(?string $nome = null): array {
        if ($nome) {
            $stmt = $this->db->prepare("SELECT * FROM autores WHERE nome LIKE :nome ORDER BY id");
            $stmt->execute([':nome' => "%$nome%"]);
        } else {
            $stmt = $this->db->query("SELECT * FROM autores ORDER BY id");
        }
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM autores WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $res = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $res ?: null;
    }

    public function create(array $data): int {
        $stmt = $this->db->prepare("INSERT INTO autores (nome, nacionalidade, data_nascimento) VALUES (:nome,:nacionalidade,:data_nascimento)");
        $stmt->execute([
            ':nome' => $data['nome'],
            ':nacionalidade' => $data['nacionalidade'] ?? null,
            ':data_nascimento' => $data['data_nascimento'] ?? null
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("UPDATE autores SET nome = :nome, nacionalidade = :nacionalidade, data_nascimento = :data_nascimento WHERE id = :id");
        return $stmt->execute([
            ':nome' => $data['nome'],
            ':nacionalidade' => $data['nacionalidade'] ?? null,
            ':data_nascimento' => $data['data_nascimento'] ?? null,
            ':id' => $id
        ]);
    }

    public function patch(int $id, array $data): bool {
        $fields = [];
        $params = [':id' => $id];
        if (isset($data['nome'])) { $fields[] = 'nome = :nome'; $params[':nome'] = $data['nome']; }
        if (array_key_exists('nacionalidade', $data)) { $fields[] = 'nacionalidade = :nacionalidade'; $params[':nacionalidade'] = $data['nacionalidade']; }
        if (array_key_exists('data_nascimento', $data)) { $fields[] = 'data_nascimento = :data_nascimento'; $params[':data_nascimento'] = $data['data_nascimento']; }
        if (empty($fields)) return false;
        $sql = "UPDATE autores SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM autores WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}