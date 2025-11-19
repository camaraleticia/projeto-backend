<?php
namespace Src\Services;

use Src\Repositories\LivroRepository;

class LivroService {
    private LivroRepository $repo;
    public function __construct(LivroRepository $repo) { $this->repo = $repo; }

    public function isIsbnUnique(?string $isbn, ?int $exceptId = null): bool {
        if (!$isbn) return true;
        $found = $this->repo->findByIsbn($isbn);
        if (!$found) return true;
        if ($exceptId !== null && (int)$found['id'] === $exceptId) return true;
        return false;
    }
}